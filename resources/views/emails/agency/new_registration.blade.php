<x-mail::message>
# New Agency Registration Pending

A new agency has registered on the platform and is waiting for your review.

**Agency Details:**
- **Name:** {{ $agency->name }}
- **Type:** {{ ucfirst($agency->type) }}
- **Admin User:** {{ $user->name }} ({{ $user->email }})

<x-mail::button :url="route('admin.agencies.index')">
Review Registration
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
