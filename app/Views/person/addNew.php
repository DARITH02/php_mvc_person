  <style>
.floating-input:focus~label,
.floating-input:not(:placeholder-shown)~label {
    transform: translateY(-1.5rem) scale(0.85);
    color: #3b82f6;
}

.floating-label {
    transition: all 0.2s ease-out;
    background-color: white;
    padding: 0 4px;
}

.image-preview {
    width: 200px;
    height: 200px;
    object-fit: cover;
}
  </style>

  <div class=" mx-auto">
      <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
          <h2 class="text-xl font-semibold text-slate-900 mb-6" id="formTitle">Add New Person</h2>

          <form id="personForm" class="space-y-6">
              <!-- Image Upload with Preview -->
              <div class="flex flex-col items-center mb-6">
                  <div class="relative mb-4">
                      <div id="imagePreviewContainer"
                          class="image-preview rounded-full border-4 border-slate-200 overflow-hidden bg-slate-100 flex items-center justify-center">
                          <svg id="preview-icon" class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor"
                              viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                          </svg>
                          <img id="imagePreview" src="" alt="Preview" class="image-preview  w-full hidden">
                      </div>
                      <label for="profileImage"
                          class="absolute bottom-3 right-3 bg-slate-900 text-white p-2 rounded-full cursor-pointer hover:bg-slate-800 transition-colors">
                          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                              </path>
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          </svg>
                      </label>
                  </div>
                  <input name="image" type="file" id="profileImage" accept="image/*" class="hidden">
                  <p class="text-sm text-slate-500">Upload profile picture</p>
              </div>

              <div class="relative">
                  <input name="firstName" type="text" id="firstName" placeholder=" "
                      class="bg-white floating-input w-full px-3 py-3 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-900 "
                      required>
                  <label for="firstName"
                      class="floating-label absolute left-3 top-3 text-slate-500 text-sm font-medium">
                      First Name
                  </label>
              </div>

              <div class="relative">
                  <input name="lastName" type="text" id="lastName" placeholder=" "
                      class="floating-input w-full px-3 py-3 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-900 peer"
                      required>
                  <label for="lastName" class="floating-label absolute left-3 top-3 text-slate-500 text-sm font-medium">
                      Last Name
                  </label>
              </div>

              <div class="relative">
                  <input name="email" type="email" id="email" placeholder=" "
                      class="floating-input w-full px-3 py-3 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-900 peer"
                      required>
                  <label for="email" class="floating-label absolute left-3 top-3 text-slate-500 text-sm font-medium">
                      Email
                  </label>
              </div>

              <div class="relative">
                  <input name="phone" type="tel" id="phone" placeholder=" "
                      class="floating-input w-full px-3 py-3 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-900 peer"
                      required>
                  <label for="phone" class="floating-label absolute left-3 top-3 text-slate-500 text-sm font-medium">
                      Phone
                  </label>
              </div>

              <div class="relative">
                  <input name="dob" type="date" id="dob" placeholder=" "
                      class="floating-input w-full px-3 py-3 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-900 peer"
                      required>
                  <label for="dob"
                      class="floating-label absolute left-3 top-3 text-slate-500 text-sm font-medium bg-white">
                      Date of Birth
                  </label>
              </div>

              <div class="relative">
                  <input name="age" type="number" id="age" placeholder=" " min="0" max="150"
                      class="floating-input w-full px-3 py-3 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-900 peer"
                      required>
                  <label for="age" class="floating-label absolute left-3 top-3 text-slate-500 text-sm font-medium">
                      Age
                  </label>
              </div>

              <div class="flex gap-2 pt-2">
                  <button type="submit"
                      class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-3 px-4 rounded-md transition-colors"
                      id="submitBtn">
                      Add Person
                  </button>
                  <button type="reset" id="resetBtn"
                      class="flex-1 bg-slate-200 hover:bg-slate-300 text-slate-900 font-medium py-3 px-4 rounded-md transition-colors"
                      style="display: none;">
                      Cancel
                  </button>
              </div>
          </form>
      </div>
  </div>