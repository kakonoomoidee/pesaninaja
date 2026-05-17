<?php

/**
 * Profile controller for user and admin personal information management.
 *
 * Handles profile viewing and editing, password changes, and full CRUD
 * operations for saved delivery addresses with main address designation.
 */
class ProfileController
{
    /** @var User User model instance */
    private User $userModel;

    /** @var UserAddress UserAddress model instance */
    private UserAddress $addressModel;

    /**
     * Initialize the controller with required models.
     */
    public function __construct()
    {
        $this->userModel = new User();
        $this->addressModel = new UserAddress();
    }

    /**
     * Display the profile editing form with user data and saved addresses.
     *
     * @return void
     */
    public function edit(): void
    {
        requireLogin();

        $userId = getCurrentUserId();
        $user = $this->userModel->findById($userId);
        $addresses = $this->addressModel->getByUserId($userId);
        $pageTitle = 'My Profile';

        renderView('profile/edit', compact('pageTitle', 'user', 'addresses'));
    }

    /**
     * Process the profile update form submission.
     *
     * Validates email uniqueness (excluding current user), updates personal
     * information, and optionally changes password if provided.
     *
     * @return void
     */
    public function update(): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/profile');
        }

        $userId = getCurrentUserId();

        $data = [
            'full_name' => sanitize($_POST['full_name'] ?? ''),
            'email'     => sanitize($_POST['email'] ?? ''),
            'phone'     => sanitize($_POST['phone'] ?? ''),
            'address'   => sanitize($_POST['address'] ?? ''),
        ];

        if (empty($data['full_name']) || empty($data['email'])) {
            setFlash('error', 'Full name and email are required.');
            redirect('/profile');
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
            redirect('/profile');
        }

        if ($this->userModel->findByEmailExcluding($data['email'], $userId)) {
            setFlash('error', 'This email is already used by another account.');
            redirect('/profile');
        }

        $this->userModel->update($userId, $data);

        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_new_password'] ?? '';

        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                setFlash('error', 'Profile updated, but new password must be at least 6 characters.');
                redirect('/profile');
            }

            if ($newPassword !== $confirmPassword) {
                setFlash('error', 'Profile updated, but passwords do not match.');
                redirect('/profile');
            }

            $this->userModel->updatePassword($userId, $newPassword);
        }

        $_SESSION['full_name'] = $data['full_name'];

        setFlash('success', 'Profile updated successfully.');
        redirect('/profile');
    }

    /**
     * Add a new saved delivery address for the current user.
     *
     * @return void
     */
    public function addAddress(): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/profile');
        }

        $userId = getCurrentUserId();

        $label = sanitize($_POST['address_label'] ?? '');
        if ($label === 'Other') {
            $customLabel = sanitize($_POST['custom_label'] ?? '');
            $label = !empty($customLabel) ? $customLabel : 'Other';
        }

        $data = [
            'user_id'        => $userId,
            'label'          => $label,
            'recipient_name' => sanitize($_POST['recipient_name'] ?? ''),
            'phone'          => sanitize($_POST['address_phone'] ?? ''),
            'full_address'   => sanitize($_POST['full_address'] ?? ''),
            'is_main'        => isset($_POST['is_main']) ? 1 : 0,
        ];

        if (empty($data['recipient_name']) || empty($data['full_address'])) {
            setFlash('error', 'Recipient name and address are required.');
            redirect('/profile');
        }

        $this->addressModel->create($data);
        setFlash('success', 'Address added successfully.');
        redirect('/profile');
    }

    /**
     * Update an existing saved address.
     *
     * @param int $id The address ID to update.
     * @return void
     */
    public function updateAddress(int $id): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/profile');
        }

        $address = $this->addressModel->findById($id);
        if (!$address || $address['user_id'] !== getCurrentUserId()) {
            setFlash('error', 'Address not found.');
            redirect('/profile');
        }

        $label = sanitize($_POST['address_label'] ?? '');
        if ($label === 'Other') {
            $customLabel = sanitize($_POST['custom_label'] ?? '');
            $label = !empty($customLabel) ? $customLabel : 'Other';
        }

        $data = [
            'label'          => $label,
            'recipient_name' => sanitize($_POST['recipient_name'] ?? ''),
            'phone'          => sanitize($_POST['address_phone'] ?? ''),
            'full_address'   => sanitize($_POST['full_address'] ?? ''),
        ];

        if (empty($data['recipient_name']) || empty($data['full_address'])) {
            setFlash('error', 'Recipient name and address are required.');
            redirect('/profile');
        }

        $this->addressModel->update($id, $data);
        setFlash('success', 'Address updated successfully.');
        redirect('/profile');
    }

    /**
     * Delete a saved address.
     *
     * @param int $id The address ID to delete.
     * @return void
     */
    public function deleteAddress(int $id): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/profile');
        }

        $address = $this->addressModel->findById($id);
        if (!$address || $address['user_id'] !== getCurrentUserId()) {
            setFlash('error', 'Address not found.');
            redirect('/profile');
        }

        $this->addressModel->delete($id);
        setFlash('success', 'Address deleted.');
        redirect('/profile');
    }

    /**
     * Set a saved address as the main (default) delivery address.
     *
     * @param int $id The address ID to set as main.
     * @return void
     */
    public function setMainAddress(int $id): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/profile');
        }

        $address = $this->addressModel->findById($id);
        if (!$address || $address['user_id'] !== getCurrentUserId()) {
            setFlash('error', 'Address not found.');
            redirect('/profile');
        }

        $this->addressModel->setMain(getCurrentUserId(), $id);
        setFlash('success', 'Main address updated.');
        redirect('/profile');
    }
}
