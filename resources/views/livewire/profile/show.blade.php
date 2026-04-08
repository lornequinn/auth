<div class="space-y-8">
    <h2 class="text-2xl font-bold">Profile</h2>

    @if ($canUpdateProfileInformation)
        <livewire:lq-auth.profile.update-profile-information />
    @endif

    @if ($canUpdatePassword)
        <livewire:lq-auth.profile.update-password />
    @endif

    @if ($canManageTwoFactor)
        <livewire:lq-auth.profile.two-factor-authentication />
    @endif
</div>
