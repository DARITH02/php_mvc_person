  <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
      <!-- Table Section -->
      <div class="lg:col-span-2">
          <div class="rounded-lg shadow-sm border border-slate-200 overflow-hidden bg-white">
              <!-- Header with Search -->
              <div class="px-6 py-4 border-b border-slate-200">
                  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                      <div>
                          <h2 class="text-xl font-semibold text-slate-900">Persons List</h2>
                          <p class="text-sm text-slate-600 mt-1">
                              Total: <span id="personCount">0</span> persons
                              <span id="searchResultText" class="hidden"> | <span id="filteredCount">0</span> results
                                  found</span>
                          </p>
                      </div>

                      <div class="flex gap-3">
                          <!-- Search Input -->
                          <div class="relative flex-1 md:w-64">
                              <input type="text" id="searchInput" placeholder="Search by name, email or phone..."
                                  class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                              <svg class="absolute left-3 top-2.5 w-5 h-5 text-slate-400" fill="none"
                                  stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                              </svg>
                              <button id="clearSearch"
                                  class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 hidden">
                                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"></path>
                                  </svg>
                              </button>
                          </div>

                          <!-- Add Button -->

                      </div>
                  </div>
              </div>

              <div class="overflow-x-auto">
                  <table class="w-full">
                      <thead class="bg-slate-100 border-b border-slate-200">
                          <tr>
                              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">#</th>
                              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Images</th>
                              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">First Name</th>
                              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Last Name</th>
                              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Email</th>
                              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Phone</th>
                              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Age</th>
                              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Actions</th>
                          </tr>
                      </thead>
                      <tbody id="personTableBody" class="divide-y divide-slate-200">
                          <!-- Data will be loaded here -->
                      </tbody>
                  </table>
              </div>
          </div>
      </div>
  </div>


  <style>
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-50px) scale(0.95);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

.modal-overlay {
    animation: fadeIn 0.3s ease-out;
}

.modal-content {
    animation: slideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.image-preview-container {
    position: relative;
    overflow: hidden;
}

.image-preview-container img {
    transition: transform 0.3s ease;
}

.image-preview-container:hover img {
    transform: scale(1.05);
}

.file-input-wrapper {
    position: relative;
    overflow: hidden;
    display: inline-block;
}

.file-input-wrapper input[type=file] {
    position: absolute;
    left: -9999px;
}

.gradient-border {
    background: linear-gradient(white, white) padding-box,
        linear-gradient(135deg, #667eea 0%, #764ba2 100%) border-box;
    border: 2px solid transparent;
}

.input-focus {
    transition: all 0.3s ease;
}

.input-focus:focus {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(102, 126, 234, 0.2);
}
  </style>



  <!-- Modal Overlay -->
  <div id="updateModal"
      class="modal-overlay hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-[100] flex items-center justify-center p-4">

      <!-- Modal Content -->
      <div class="modal-content bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">

          <!-- Modal Header -->
          <div class="z-50 sticky top-0 bg-gradient-to-r from-blue-600 to-blue-500 px-8 py-6 rounded-t-2xl">
              <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-3">
                      <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                              </path>
                          </svg>
                      </div>
                      <div>
                          <h2 class="text-2xl font-bold text-white">Update Person</h2>
                          <p class="text-blue-100 text-sm">Edit personal information</p>
                      </div>
                  </div>
                  <button id="closeModalBtn"
                      class="text-white hover:bg-white/20 rounded-lg p-2 transition-all duration-200">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"></path>
                      </svg>
                  </button>
              </div>
          </div>

          <!-- Modal Body -->
          <form id="updateForm" class="p-8 space-y-6">

              <!-- Image Upload Section -->
              <div class="flex justify-center mb-8">
                  <div class="text-center">
                      <div class="image-preview-container gradient-border rounded-2xl p-2 mb-4 inline-block">
                          <img id="imagePreview" src="https://via.placeholder.com/150" alt="Profile Preview"
                              class="w-32 h-32 rounded-xl object-cover">
                      </div>
                      <div class="file-input-wrapper">
                          <label for="imageInput"
                              class="cursor-pointer px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-medium shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 inline-block">
                              <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor"
                                  viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                  </path>
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                              </svg>
                              Choose Photo
                          </label>
                          <input type="file" id="imageInput" name="image" accept="image/*" class="hidden">
                      </div>
                      <p class="text-xs text-slate-500 mt-2">PNG, JPG, GIF up to 5MB</p>
                  </div>
              </div>

              <!-- Form Fields Grid -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                  <!-- First Name -->
                  <div class="space-y-2">
                      <label class="block text-sm font-semibold text-slate-700">
                          First Name <span class="text-red-500">*</span>
                      </label>
                      <div class="relative">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                              </svg>
                          </div>
                          <input type="text" name="firstName" id="firstName" required
                              class="input-focus w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                              placeholder="John">
                      </div>
                  </div>

                  <!-- Last Name -->
                  <div class="space-y-2">
                      <label class="block text-sm font-semibold text-slate-700">
                          Last Name <span class="text-red-500">*</span>
                      </label>
                      <div class="relative">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                              </svg>
                          </div>
                          <input type="text" name="lastName" id="lastName" required
                              class="input-focus w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                              placeholder="Doe">
                      </div>
                  </div>

                  <!-- Email -->
                  <div class="space-y-2">
                      <label class="block text-sm font-semibold text-slate-700">
                          Email Address <span class="text-red-500">*</span>
                      </label>
                      <div class="relative">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                  </path>
                              </svg>
                          </div>
                          <input type="email" name="email" id="email" required
                              class="input-focus w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                              placeholder="john@example.com">
                      </div>
                  </div>

                  <!-- Phone -->
                  <div class="space-y-2">
                      <label class="block text-sm font-semibold text-slate-700">
                          Phone Number
                      </label>
                      <div class="relative">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                  </path>
                              </svg>
                          </div>
                          <input type="tel" name="phone" id="phone"
                              class="input-focus w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                              placeholder="+1 (555) 000-0000">
                      </div>
                  </div>

                  <!-- Date of Birth -->
                  <div class="space-y-2">
                      <label class="block text-sm font-semibold text-slate-700">
                          Date of Birth
                      </label>
                      <div class="relative">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                  </path>
                              </svg>
                          </div>
                          <input type="date" name="dob" id="dob"
                              class="input-focus w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all">
                      </div>
                  </div>

                  <!-- Age -->
                  <div class="space-y-2">
                      <label class="block text-sm font-semibold text-slate-700">
                          Age
                      </label>
                      <div class="relative">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                              </svg>
                          </div>
                          <input type="number" name="age" id="age" min="0" max="150"
                              class="input-focus w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                              placeholder="25">
                      </div>
                  </div>
              </div>

              <!-- Hidden ID Field -->
              <input type="hidden" name="id" id="personId">

              <!-- Action Buttons -->
              <div class="flex gap-4 pt-6 border-t border-slate-200">
                  <button type="button" id="cancelBtn"
                      class="flex-1 px-6 py-3 border-2 border-slate-300 text-slate-700 rounded-lg font-semibold hover:bg-slate-50 transition-all duration-200">
                      Cancel
                  </button>
                  <button type="submit"
                      class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                      <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                          </path>
                      </svg>
                      Update Person
                  </button>
              </div>
          </form>
      </div>
  </div>