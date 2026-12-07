<x-layouts.shop title="Profile">
    <div class="container-shop pt-10">
        <h1 class="font-display text-5xl">Profile</h1>
        <x-account-nav class="mt-8" />

        <div class="mt-10 grid gap-16 lg:grid-cols-2">
            <form method="post" action="{{ route('account.profile.update') }}" class="space-y-5">
                @csrf @method('put')
                <h2 class="text-lg font-medium">Your details</h2>
                <x-field name="name" label="Full name" :value="$user->name" autocomplete="name" required />
                <x-field name="email" label="Email" type="email" :value="$user->email" autocomplete="email" required />
                <x-field name="phone" label="Phone" type="tel" :value="$user->phone" autocomplete="tel" />
                <x-field name="address_line" label="Street address" :value="$user->address_line" autocomplete="street-address" />
                <div class="grid grid-cols-2 gap-5">
                    <x-field name="city" label="City" :value="$user->city" autocomplete="address-level2" />
                    <x-field name="postal_code" label="Postal code" :value="$user->postal_code" inputmode="numeric" maxlength="5" />
                </div>
                <button class="btn-primary">Save details</button>
            </form>

            <form method="post" action="{{ route('account.profile.password') }}" class="h-fit space-y-5 bg-white p-8">
                @csrf @method('put')
                <h2 class="text-lg font-medium">Change password</h2>
                <x-field name="current_password" label="Current password" type="password" bag="password" autocomplete="current-password" required />
                <x-field name="password" label="New password" type="password" bag="password" autocomplete="new-password" hint="At least 8 characters, with letters and numbers." required id="new-password" />
                <x-field name="password_confirmation" label="Confirm new password" type="password" bag="password" autocomplete="new-password" required />
                <button class="btn-secondary">Update password</button>
            </form>
        </div>
    </div>
</x-layouts.shop>
