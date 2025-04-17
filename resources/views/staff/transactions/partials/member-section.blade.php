<div class="border-t pt-4 mb-6">
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-2">Customer Type</label>
        <select id="memberType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="non-member">Non-Member</option>
            <option value="member">Member</option>
            <option value="new-member">New Member</option>
        </select>
    </div>

    <!-- Member Fields -->
    <div id="memberFields" class="hidden space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
            <input type="text" id="memberPhone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <p id="memberPointsInfo" class="mt-1 text-sm text-gray-500 hidden">
                Available Points: <span id="pointsAmount">0</span>
            </p>
        </div>

        <!-- Points Usage Checkbox -->
        <div id="pointsSection" class="hidden">
            <label class="flex items-center space-x-2">
                <input type="checkbox" id="usePoints" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <span class="text-sm text-gray-700">Use points as discount</span>
            </label>
        </div>

        <!-- New Member Name Field -->
        <div id="newMemberField" class="hidden">
            <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
            <input type="text" id="memberName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>
</div>
