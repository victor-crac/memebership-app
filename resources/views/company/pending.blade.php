{{-- resources/views/company/pending.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Registration Pending</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">

    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-2xl w-full bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-6 shadow-lg">
            
            <div class="flex items-center mb-4">
                <svg class="w-12 h-12 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="ml-4">
                    <h2 class="text-2xl font-bold text-blue-800 dark:text-blue-200">
                        Company Registration Under Review
                    </h2>
                </div>
            </div>
            
            <p class="text-blue-700 dark:text-blue-300 mb-4">
                Thank you for submitting your company registration. Our admin team is currently reviewing your application.
            </p>
            
            <p class="text-blue-700 dark:text-blue-300 mb-4">
                This process typically takes <strong>3-5 business days</strong>. You will receive an email notification once your company has been approved or if we need any additional information.
            </p>

            <div class="mt-6 pt-6 border-t border-blue-200 dark:border-blue-700">
                <p class="text-sm text-blue-600 dark:text-blue-400 mb-4">
                    In the meantime, feel free to explore:
                </p>
                <ul class="list-disc list-inside text-sm text-blue-700 dark:text-blue-300 space-y-2">
                    <li>Our <a href="#" class="underline hover:text-blue-900 dark:hover:text-blue-100">FAQ section</a></li>
                    <li>Platform <a href="#" class="underline hover:text-blue-900 dark:hover:text-blue-100">documentation</a></li>
                    <li><a href="#" class="underline hover:text-blue-900 dark:hover:text-blue-100">Contact support</a> if you have questions</li>
                </ul>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="text-blue-800 dark:text-blue-200 underline hover:text-blue-900 dark:hover:text-blue-100 text-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>

</body>
</html>
