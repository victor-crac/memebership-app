<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Pending User Approvals</h2>

    @if($pendingUsers->isEmpty())
        <p class="text-gray-500">No pending users 🎉</p>
    @else
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2">Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingUsers as $user)
                    <tr class="border-t">
                        <td class="p-2">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="text-yellow-600">{{ ucfirst($user->status) }}</span></td>
                        <td>
                            <button wire:click="selectUser({{ $user->id }})" class="text-blue-500 hover:underline">Review</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($selectedUser)
        <div class="mt-6 border-t pt-4">
            <h3 class="font-semibold text-lg mb-2">Review {{ $selectedUser->name }}</h3>
            <p><strong>Email:</strong> {{ $selectedUser->email }}</p>

            <textarea wire:model.defer="comments" placeholder="Add comments (for rejection)" class="border rounded w-full mt-3 p-2"></textarea>

            <div class="flex space-x-2 mt-3">
                <button wire:click="approve({{ $selectedUser->id }})" class="bg-green-600 text-white px-4 py-1 rounded hover:bg-green-700">Approve</button>
                <button wire:click="reject({{ $selectedUser->id }})" class="bg-red-600 text-white px-4 py-1 rounded hover:bg-red-700">Reject</button>
            </div>
        </div>
    @endif
</div>
