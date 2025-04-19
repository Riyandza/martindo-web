<div class="border-t pt-4 mb-6">
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-2">Customer Type</label>
        <select id="memberType" 
                onchange="handleMemberTypeChange(this.value)"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="non-member">Non-Member</option>
            <option value="member">Member</option>
            <option value="new-member">New Member</option>
        </select>
    </div>

    <!-- Member Fields -->
    <div id="memberFields" class="hidden space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
            <div class="flex space-x-2">
                <input type="text" 
                       id="memberPhone" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <p id="memberPointsInfo" class="mt-1 text-sm text-gray-500 hidden">
                Available Points: <span id="memberPoints">0</span>
            </p>
        </div>
    </div>

    <div id="newMemberForm" class="hidden space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
            <input type="text" 
                   id="memberName" 
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <!-- Points Section -->
    <div id="pointsSection" class="hidden mt-4">
        <label class="flex items-center space-x-2">
            <input type="checkbox" 
                   id="usePoints" 
                   onchange="handlePointsChange(this)"
                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <span class="text-sm text-gray-700">Use points as discount</span>
        </label>
    </div>
</div>
