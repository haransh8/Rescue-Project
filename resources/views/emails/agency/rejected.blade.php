<x-mail::message>
# Agency Registration Update

Dear {{ $user->name }},

We regret to inform you that your registration for **{{ $agency->name }}** has been declined at this time.

If you believe this is an error or would like to provide additional information, please contact our support team.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
