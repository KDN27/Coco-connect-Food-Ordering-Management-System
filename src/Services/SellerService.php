<?php

declare(strict_types=1);

namespace CocoConnect\Services;

use CocoConnect\Models\SellerProfile;
use CocoConnect\Repositories\SellerRepository;
use CocoConnect\Repositories\UserRepository;
use PDOException;
use RuntimeException;

/**
 * Application service coordinating seller applications and administrator reviews.
 */
final class SellerService
{
    private SellerRepository $sellers;

    private UserRepository $users;

    public function __construct(SellerRepository $sellers, UserRepository $users)
    {
        $this->sellers = $sellers;
        $this->users = $users;
    }

    public function requireApprovedSellerId(int $userId): int
    {
        $sellerId = $this->sellers->findApprovedSellerIdByUserId($userId);

        if ($sellerId === null) {
            http_response_code(403);
            exit('An approved seller profile is required.');
        }

        return $sellerId;
    }

    public function getRejectionReason(int $userId): ?string
    {
        $profile = $this->sellers->findByUserId($userId);

        return $profile?->getRejectionReason();
    }

    /**
     * @param  array<string, mixed> $input
     * @return array{redirect: string, message: string, type: string}
     */
    public function submitApplication(int $userId, array $input): array
    {
        $profile = new SellerProfile(
            $userId,
            is_string($input['business_name'] ?? null) ? $input['business_name'] : '',
            is_string($input['business_description'] ?? null) ? $input['business_description'] : null,
            is_string($input['contact_phone'] ?? null) ? $input['contact_phone'] : null,
            is_string($input['address_line'] ?? null) ? $input['address_line'] : null,
            is_string($input['barangay'] ?? null) ? $input['barangay'] : null,
            is_string($input['city'] ?? null) ? $input['city'] : '',
            is_string($input['province'] ?? null) ? $input['province'] : ''
        );
        $profile->validate();

        $existing = $this->sellers->findByUserId($userId);

        if ($existing !== null && $existing->isApproved()) {
            return [
                'redirect' => 'seller/dashboard.php',
                'message' => 'Your seller account is already approved.',
                'type' => 'success',
            ];
        }

        if ($existing !== null && $existing->isPending()) {
            return [
                'redirect' => 'seller/apply.php',
                'message' => 'Your application is already awaiting review.',
                'type' => 'error',
            ];
        }

        if ($existing !== null) {
            $profile->setId((int) $existing->getId());
            $this->sellers->resubmitApplication($profile);
        } else {
            $this->sellers->createApplication($profile);
        }

        return [
            'redirect' => 'seller/apply.php',
            'message' => 'Seller application submitted for administrator review.',
            'type' => 'success',
        ];
    }

    public function reviewApplication(int $sellerId, string $action, int $reviewerId, string $reason): string
    {
        $reason = trim($reason);

        if ($sellerId <= 0 || ($action !== 'approve' && $action !== 'reject') || mb_strlen($reason, 'UTF-8') > 500) {
            throw new RuntimeException('Invalid application action or rejection reason.');
        }

        $this->sellers->beginTransaction();

        try {
            $application = $this->sellers->findPendingByIdForUpdate($sellerId);

            if ($application === null) {
                $this->sellers->rollBack();
                throw new RuntimeException('That application is no longer pending.');
            }

            $approved = $action === 'approve';
            $newStatus = $approved ? 'approved' : 'rejected';

            if ($approved && !$this->users->promoteCustomerToSeller($application->getUserId())) {
                throw new RuntimeException('The applicant account is not an eligible customer account.');
            }

            $storedReason = $approved || $reason === '' ? null : $reason;
            if (!$this->sellers->updateReviewDecision($sellerId, $newStatus, $reviewerId, $storedReason)) {
                throw new RuntimeException('The seller application changed during review.');
            }

            $this->sellers->commit();

            return $newStatus;
        } catch (PDOException | RuntimeException $exception) {
            $this->sellers->rollBack();
            error_log('CocoConnect seller review error: ' . $exception->getMessage());
            if ($exception->getMessage() === 'That application is no longer pending.') {
                throw $exception;
            }
            throw new RuntimeException('The seller application could not be updated.', 0, $exception);
        }
    }
}
