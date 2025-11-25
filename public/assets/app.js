$(document).ready(function () {
  // Function to set active menu based on current URL
  function setActiveMenu() {
    var path = window.location.pathname; // e.g., /people
    $("#menu .menu-item").each(function () {
      if ($(this).attr("href") === path) {
        $(this).addClass("bg-white bg-opacity-20 text-white transition-all");
      } else {
        $(this).removeClass("bg-white bg-opacity-20 transition-all");
      }
    });
  }

  // Set active on page load
  setActiveMenu();

  // Optional: highlight on click before page reloads
  $("#menu .menu-item").click(function () {
    $("#menu .menu-item").removeClass("bg-white bg-opacity-20  transition-all");
    $(this).addClass("bg-white bg-opacity-20 text-white transition-all");
  });
});

// Toggle dropdown
const profileToggle = $("#profileToggle");
const profileDropdown = $("#profileDropdown");
const dropdownArrow = $("#dropdownArrow");

profileToggle.on("click", function (e) {
  e.stopPropagation();
  profileDropdown.toggleClass("hidden");
  dropdownArrow.toggleClass("rotate-180");
});

// Close dropdown when clicking outside
$(document).on("click", function (e) {
  if (
    !profileToggle.is(e.target) &&
    !profileToggle.has(e.target).length &&
    !profileDropdown.is(e.target) &&
    !profileDropdown.has(e.target).length
  ) {
    profileDropdown.addClass("hidden");
    dropdownArrow.removeClass("rotate-180");
  }
});

$(function () {
  // ===== IMAGE PREVIEW =====
  $("#profileImage").on("change", function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
      $("#imagePreview").attr("src", e.target.result).removeClass("hidden");
      $("#preview-icon").addClass("hidden");
    };
    reader.readAsDataURL(file);
  });

  // ===== FLOATING LABELS =====
  function toggleLabel($input) {
    if ($input.val().trim() !== "") {
      $input.addClass("has-value");
    } else {
      $input.removeClass("has-value");
    }
  }

  $(".floating-input").each(function () {
    toggleLabel($(this));
  });

  $(".floating-input").on("input blur", function () {
    toggleLabel($(this));
  });

  // ===== FORM RESET BUTTON =====
  const $form = $("#personForm");
  const $resetBtn = $("#resetBtn");
  const $inputs = $form.find("input");

  function toggleReset() {
    const hasValue = $inputs.toArray().some((inp) => {
      if (inp.type === "file") return inp.files.length > 0;
      return $(inp).val().trim() !== "";
    });
    $resetBtn.toggle(hasValue);
  }

  $inputs.on("input change", toggleReset);

  $resetBtn.on("click", function () {
    $inputs.val("");
    $("#imagePreview").addClass("hidden");
    $("#preview-icon").removeClass("hidden");
    $resetBtn.hide();
    $(".floating-input").removeClass("has-value");
  });

  $("#personForm").on("submit", function (e) {
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
      url: "/people/store",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (res) {
        if (res.success) {
          Toastify({
            text: res.message,
            duration: 3000,
            newWindow: true,
            close: true,
            gravity: "top", // `top` or `bottom`
            position: "center", // `left`, `center` or `right`
            stopOnFocus: true, // Prevents dismissing of toast on hover
            style: {
              background: "linear-gradient(to right, #00b09b, #96c93d)",
            },
            onClick: function () {}, // Callback after click
          }).showToast();
          $("#personForm")[0].reset();
          $("#imagePreview").addClass("hidden");
          $("#preview-icon").removeClass("hidden");

          // Optional: append new person to table
          // appendToTable(res.data);
        } else {
          Toastify({
            text: res.message,
            duration: 3000,
            newWindow: true,
            close: true,
            gravity: "top", // `top` or `bottom`
            position: "center", // `left`, `center` or `right`
            stopOnFocus: true, // Prevents dismissing of toast on hover
            style: {
              background: "linear-gradient(to right, #fd0000ff, #d91900ff)",
            },
            onClick: function () {}, // Callback after click
          }).showToast();
        }
      },
      error: function (xhr) {
        Toastify({
          text: "Error: " + xhr.responseText,
          duration: 3000,

          newWindow: true,
          close: true,
          gravity: "top", // `top` or `bottom`
          position: "center", // `left`, `center` or `right`
          stopOnFocus: true, // Prevents dismissing of toast on hover
          style: {
            background: "linear-gradient(to right, #fd0000ff, #d91900ff)",
          },
          onClick: function () {}, // Callback after click
        }).showToast();
      },
    });
  });
});

//search and load
$(document).ready(function () {
  let allPersons = []; // Store all persons data

  function loadPersons() {
    // Skeleton loading HTML
    const skeletonLoading = `
                    ${[1, 2, 3, 4, 5]
                      .map(
                        () => `
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4"><div class="skeleton h-4 w-24 rounded"></div></td>
                            <td class="px-6 py-4"><div class="skeleton h-4 w-24 rounded"></div></td>
                            <td class="px-6 py-4"><div class="skeleton h-4 w-40 rounded"></div></td>
                            <td class="px-6 py-4"><div class="skeleton h-4 w-28 rounded"></div></td>
                            <td class="px-6 py-4"><div class="skeleton h-4 w-12 rounded"></div></td>
                            <td class="px-6 py-4"><div class="skeleton h-8 w-20 rounded"></div></td>
                        </tr>
                    `
                      )
                      .join("")}
                `;

    $("#personTableBody").html(skeletonLoading);

    $.ajax({
      url: "/persons-data", // AJAX route
      method: "GET",
      dataType: "json",
      success: function (data) {
        allPersons = data; // Store data for searching
        displayPersons(data);
      },
      error: function () {
        $("#personTableBody").html(`
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center space-y-2">
                                        <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-red-600 font-medium">Failed to load data.</p>
                                        <button onclick="loadPersons()" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Try Again</button>
                                    </div>
                                </td>
                            </tr>
                        `);
        $("#personCount").text(0);
      },
    });
  }

  function displayPersons(data, isFiltered = false) {
    let html = "";

    if (data.length > 0) {
      data.forEach(function (person, index) {
        html += `
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-900">${index + 1}</td> 
                    <td class="px-6 py-4">
                            ${
                              person.image
                                ? `<img src="/assets/uploads/${person.image}" alt="Person Image" class="w-12 h-12 object-cover rounded-full">`
                                : "No Image"
                            }
                    </td>

                    <td class="px-6 py-4 text-slate-900">${
                      person.firstName
                    }</td>
                    <td class="px-6 py-4 text-slate-900">${person.lastName}</td>
                    <td class="px-6 py-4 text-slate-600">${person.email}</td>
                    <td class="px-6 py-4 text-slate-600">${
                      person.phone || "N/A"
                    }</td>
                    <td class="px-6 py-4 text-slate-600">${
                      person.age || "N/A"
                    }</td>
               
                    <td class="px-6 py-4">
                        <div class="flex gap-5">
                            <button id="openModalBtn" class="btn-update text-blue-600 hover:text-blue-800 font-medium text-sm" data-id="${
                              person.id
                            }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round-pen-icon lucide-user-round-pen"><path d="M2 21a8 8 0 0 1 10.821-7.487"/><path d="M21.378 16.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"/><circle cx="10" cy="8" r="5"/></svg>
                            </button>
                            <button class="btn-delete text-red-600 hover:text-red-800 font-medium text-sm" data-id="${
                              person.id
                            }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eraser-icon lucide-eraser"><path d="M21 21H8a2 2 0 0 1-1.42-.587l-3.994-3.999a2 2 0 0 1 0-2.828l10-10a2 2 0 0 1 2.829 0l5.999 6a2 2 0 0 1 0 2.828L12.834 21"/><path d="m5.082 11.09 8.828 8.828"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
      });

      if (isFiltered) {
        $("#searchResultText").removeClass("hidden");
        $("#filteredCount").text(data.length);
      } else {
        $("#searchResultText").addClass("hidden");
      }

      $("#personCount").text(allPersons.length);
    } else {
      html = `
            <tr>
                <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                    <div class="flex flex-col items-center space-y-2">
                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <p class="font-medium">No persons found.</p>
                        <p class="text-sm">Click "Add Person" to create your first entry.</p>
                    </div>
                </td>
            </tr>
        `;
      $("#personCount").text(0);
      $("#searchResultText").addClass("hidden");
    }

    $("#personTableBody").html(html);
  }

  // Search functionality
  $("#searchInput").on("input", function () {
    const searchTerm = $(this).val().toLowerCase().trim();

    if (searchTerm.length > 0) {
      $("#clearSearch").removeClass("hidden");

      const filteredPersons = allPersons.filter((person) => {
        return (
          person.firstName.toLowerCase().includes(searchTerm) ||
          person.lastName.toLowerCase().includes(searchTerm) ||
          person.email.toLowerCase().includes(searchTerm) ||
          person.phone.toLowerCase().includes(searchTerm)
        );
      });

      displayPersons(filteredPersons, true);
    } else {
      $("#clearSearch").addClass("hidden");
      displayPersons(allPersons, false);
    }
  });

  // Clear search
  $("#clearSearch").on("click", function () {
    $("#searchInput").val("");
    $(this).addClass("hidden");
    displayPersons(allPersons, false);
  });

  loadPersons(); // Initial load

  // Make loadPersons available globally for retry button
  window.loadPersons = loadPersons;
});

// dashboard

$(document).ready(function () {
  // ---------------- Chart Data Structure ----------------
  let data = {
    months: [
      "Jan",
      "Feb",
      "Mar",
      "Apr",
      "May",
      "Jun",
      "Jul",
      "Aug",
      "Sep",
      "Oct",
      "Nov",
      "Dec",
    ],
    ageGroups: {
      "18-24": Array(12).fill(0),
      "25-34": Array(12).fill(0),
      "35-44": Array(12).fill(0),
      "45+": Array(12).fill(0),
    },
    colors: {
      "18-24": "#EF4444",
      "25-34": "#14B8A6",
      "35-44": "#0EA5E9",
      "45+": "#F97316",
    },
  };

  let currentFilter = "all";
  const canvas = document.getElementById("lineChart");
  const ctx = canvas.getContext("2d");
  const tooltip = document.getElementById("tooltip");

  // ---------------- Fetch Persons Data ----------------
  async function fetchPersons() {
    try {
      const res = await fetch("/data-dashboard"); // PHP endpoint
      const persons = await res.json();

      // Aggregate per age group and month
      persons.forEach((person) => {
        const age = Number(person.age);
        if (!age) return;

        const createdAt = new Date(person.created_at);
        if (isNaN(createdAt)) return;

        const month = createdAt.getMonth(); // 0-11

        if (age >= 18 && age <= 24) data.ageGroups["18-24"][month]++;
        else if (age >= 25 && age <= 34) data.ageGroups["25-34"][month]++;
        else if (age >= 35 && age <= 44) data.ageGroups["35-44"][month]++;
        else if (age >= 45) data.ageGroups["45+"][month]++;
      });

      resizeCanvas(); // Draw chart after data loaded
    } catch (err) {
      console.error("Failed to fetch persons data", err);
    }
  }

  // ---------------- Canvas Resize ----------------
  function resizeCanvas() {
    const parent = canvas.parentElement;
    canvas.width = parent.clientWidth;
    canvas.height = parent.clientHeight;
    drawChart();
  }
  window.addEventListener("resize", resizeCanvas);
  fetchPersons();

  // ---------------- Draw Chart ----------------
  function drawChart(highlight = null) {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    const padding = 60;
    const chartW = canvas.width - padding * 2;
    const chartH = canvas.height - padding * 2;

    let datasets = [];
    if (currentFilter === "all") {
      Object.keys(data.ageGroups).forEach((age) => {
        datasets.push({
          label: age,
          values: data.ageGroups[age],
          color: data.colors[age],
        });
      });
    } else {
      datasets.push({
        label: currentFilter,
        values: data.ageGroups[currentFilter],
        color: data.colors[currentFilter],
      });
    }

    const maxValue = Math.max(...datasets.flatMap((ds) => ds.values), 1); // avoid zero max

    // Grid & Labels
    ctx.strokeStyle = "#e5e7eb";
    for (let i = 0; i <= 5; i++) {
      const y = padding + (chartH / 5) * i;
      ctx.beginPath();
      ctx.moveTo(padding, y);
      ctx.lineTo(canvas.width - padding, y);
      ctx.stroke();
      ctx.fillStyle = "#6b7280";
      ctx.font = "12px sans-serif";
      ctx.textAlign = "right";
      ctx.fillText(
        Math.round(maxValue - (maxValue / 5) * i),
        padding - 10,
        y + 4
      );
    }

    data.months.forEach((m, i) => {
      const x = padding + (chartW / (data.months.length - 1)) * i;
      ctx.fillStyle = "#6b7280";
      ctx.textAlign = "center";
      ctx.fillText(m, x, canvas.height - padding + 20);
    });

    // Draw lines & points
    datasets.forEach((ds) => {
      ctx.lineWidth = highlight === ds.label ? 6 : 3;
      ctx.strokeStyle = ds.color;
      ctx.beginPath();
      ds.values.forEach((v, i) => {
        const x = padding + (chartW / (data.months.length - 1)) * i;
        const y = padding + chartH - (v / maxValue) * chartH;
        if (i === 0) ctx.moveTo(x, y);
        else ctx.lineTo(x, y);
      });
      ctx.stroke();

      ds.values.forEach((v, i) => {
        const x = padding + (chartW / (data.months.length - 1)) * i;
        const y = padding + chartH - (v / maxValue) * chartH;
        ctx.fillStyle = "#fff";
        ctx.beginPath();
        ctx.arc(x, y, 5, 0, Math.PI * 2);
        ctx.fill();
        ctx.strokeStyle = ds.color;
        ctx.lineWidth = 2;
        ctx.stroke();
      });
    });

    updateLegend(datasets);
    updateStats(datasets);
  }

  // ---------------- Tooltip ----------------
  canvas.addEventListener("mousedown", (e) => handleTooltip(e, true));
  canvas.addEventListener("mousemove", (e) => handleTooltip(e, false));
  canvas.addEventListener("mouseup", () => {
    tooltip.classList.add("hidden");
    drawChart();
  });

  function handleTooltip(e, isHold) {
    const rect = canvas.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    const padding = 60;
    const chartW = canvas.width - padding * 2;
    const chartH = canvas.height - padding * 2;
    let nearest = null;

    Object.keys(data.ageGroups).forEach((age) => {
      data.ageGroups[age].forEach((v, i) => {
        const px = padding + (chartW / (12 - 1)) * i;
        const py =
          padding + chartH - (v / Math.max(...data.ageGroups[age], 1)) * chartH;
        if (Math.hypot(x - px, y - py) < 10) {
          nearest = {
            age,
            value: v,
            month: data.months[i],
            x: px,
            y: py,
          };
        }
      });
    });

    if (nearest && isHold) {
      tooltip.innerHTML = `
            <div class='font-semibold text-sm'>${nearest.month}</div>
            <div class='text-xs'>${nearest.age}</div>
            <div class='text-xs'>Value: ${nearest.value}</div>
        `;
      tooltip.style.left = `${nearest.x + 10}px`;
      tooltip.style.top = `${nearest.y - 40}px`;
      tooltip.classList.remove("hidden");
      drawChart(nearest.age);
    }
  }

  // ---------------- Legend + Stats ----------------
  function updateLegend(datasets) {
    document.getElementById("legend").innerHTML = datasets
      .map(
        (ds) => `
        <div class="flex items-center gap-2">
            <div class="w-5 h-1.5 rounded-full" style="background:${ds.color}"></div>
            <span class="text-gray-700 text-sm">${ds.label}</span>
        </div>
    `
      )
      .join("");
  }

  function updateStats(datasets) {
    document.getElementById("stats").innerHTML = datasets
      .map((ds) => {
        const total = ds.values.reduce((a, b) => a + b, 0);
        const avg = Math.round(total / ds.values.length);

        const growth =
          ds.values[0] === 0
            ? 0
            : (
                ((ds.values.at(-1) - ds.values[0]) / ds.values[0]) *
                100
              ).toFixed(1);
        return `
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl text-white">
                <div class="text-sm opacity-80">${ds.label} - Avg</div>
                <div class="text-2xl font-bold">${avg}</div>
            </div>
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl text-white">
                <div class="text-sm opacity-80">${ds.label} - Growth</div>
                <div class="text-2xl font-bold">${growth}%</div>
            </div>
        `;
      })
      .join("");
  }

  // ---------------- Age Filter Buttons ----------------
  document.querySelectorAll(".age-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
      document
        .querySelectorAll(".age-btn")
        .forEach((b) => b.classList.remove("bg-indigo-500", "text-white"));
      this.classList.add("bg-indigo-500", "text-white");
      currentFilter = this.dataset.age;
      drawChart();
    });
  });
});

// update

$(document).ready(function () {
  const $modal = $("#updateModal");
  const $form = $("#updateForm");
  const $imageInput = $("#imageInput");
  const $imagePreview = $("#imagePreview");

  // Open modal function
  function openModal(person) {
    $("#personId").val(person.id);
    $("#firstName").val(person.firstName);
    $("#lastName").val(person.lastName);
    $("#email").val(person.email);
    $("#phone").val(person.phone || "");
    $("#dob").val(person.dob || "");
    $("#age").val(person.age || "");
    $imagePreview.attr(
      "src",
      person.image
        ? `/assets/uploads/${person.image}`
        : "https://via.placeholder.com/150"
    );

    $modal.removeClass("hidden");
    $("body").css("overflow", "hidden");
  }

  // Close modal function
  function closeModal() {
    $modal.addClass("hidden");
    $("body").css("overflow", "auto");
    $form[0].reset();
    $imagePreview.attr("src", "https://via.placeholder.com/150");
  }

  // Close modal events
  $("#closeModalBtn, #cancelBtn").on("click", closeModal);
  $modal.on("click", function (e) {
    if (e.target === this) closeModal();
  });
  $(document).on("keydown", function (e) {
    if (e.key === "Escape") closeModal();
  });

  // Image preview
  $imageInput.on("change", function () {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        $imagePreview.attr("src", e.target.result);
      };
      reader.readAsDataURL(file);
    }
  });

  // Fetch person data from server and open modal
  $(document).on("click", ".btn-update", function () {
    const personId = $(this).data("id");

    $.ajax({
      url: `/persons-edit?id=${personId}`, //  query string works
      type: "GET",
      dataType: "json",
      success: openModal,
      error: function (err) {
        console.error("Failed to fetch person:", err);
      },
    });
  });

  // Form submit (update)
  $form.on("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    $.ajax({
      url: "/people/update", //  Match the route in your router
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json", //  Expect JSON from server
      success: function (response) {
        if (response.success) {
          // alert(response.message); // show success message

          Toastify({
            text: response.message,
            duration: 3000,
            newWindow: true,
            close: true,
            gravity: "top", // `top` or `bottom`
            position: "center", // `left`, `center` or `right`
            stopOnFocus: true, // Prevents dismissing of toast on hover
            style: {
              background: "linear-gradient(to right, #00b09b, #96c93d)",
            },
            onClick: function () {}, // Callback after click
          }).showToast();
          closeModal();

          // Optionally refresh table or update the row dynamically
          if (window.loadPersons) window.loadPersons(); // reload table
        } else {
          // alert(response.message); // show validation error

          Toastify({
            text: response.message,
            duration: 3000,
            newWindow: true,
            close: true,
            gravity: "top", // `top` or `bottom`
            position: "center", // `left`, `center` or `right`
            stopOnFocus: true, // Prevents dismissing of toast on hover
            style: {
              background: "linear-gradient(to right, #ff0000ff, #e70000ff)",
            },
            onClick: function () {}, // Callback after click
          }).showToast();
        }
      },
      error: function (xhr, status, error) {
        console.error("Update failed:", xhr, status, error);
        alert("An error occurred while updating the person.");

        Toastify({
          text: "An error occurred while updating the person.",
          duration: 3000,
          newWindow: true,
          close: true,
          gravity: "top", // `top` or `bottom`
          position: "center", // `left`, `center` or `right`
          stopOnFocus: true, // Prevents dismissing of toast on hover
          style: {
            background: "linear-gradient(to right, #ff0000ff, #ff0000ff)",
          },
          onClick: function () {}, // Callback after click
        }).showToast();
      },
    });
  });

  // Function to render table
  function displayPersons(data) {
    let html = "";
    data.forEach((person, i) => {
      html += `
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4">${i + 1}</td>
                <td class="px-6 py-4">${
                  person.image
                    ? `<img src="/assets/uploads/${person.image}" class="w-12 h-12 object-cover rounded-full">`
                    : "No Image"
                }</td>
                <td class="px-6 py-4">${person.firstName}</td>
                <td class="px-6 py-4">${person.lastName}</td>
                <td class="px-6 py-4">${person.email}</td>
                <td class="px-6 py-4">${person.phone || "N/A"}</td>
                <td class="px-6 py-4">${person.age || "N/A"}</td>
                <td class="px-6 py-4">
                    <div class="flex gap-5">
                        <button class="btn-update text-blue-600 hover:text-blue-800 font-medium text-sm" data-id="${
                          person.id
                        }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round-pen-icon"><path d="M2 21a8 8 0 0 1 10.821-7.487"/><path d="M21.378 16.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"/><circle cx="10" cy="8" r="5"/></svg>
                        </button>
                        <button class="btn-delete text-red-600 hover:text-red-800 font-medium text-sm" data-id="${
                          person.id
                        }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eraser-icon"><path d="M21 21H8a2 2 0 0 1-1.42-.587l-3.994-3.999a2 2 0 0 1 0-2.828l10-10a2 2 0 0 1 2.829 0l5.999 6a2 2 0 0 1 0 2.828L12.834 21"/><path d="m5.082 11.09 8.828 8.828"/></svg>
                        </button>
                    </div>
                </td>
            </tr>`;
    });
    $("#personTableBody").html(html);
  }

  // Initially fetch all persons from server
  $.ajax({
    url: "/persons", // Controller route returning all persons as JSON
    type: "GET",
    dataType: "json",
    success: function (data) {
      displayPersons(data);
    },
    error: function (err) {
      console.error("Failed to fetch persons:", err);
    },
  });
});

// Delete person

$(document).on("click", ".btn-delete", function () {
  const personId = $(this).data("id");

  Notiflix.Confirm.show(
    "Delete Confirmation",
    "Do you really want to delete this person?",
    "Yes", // Confirm button text
    "Cancel", // Cancel button text
    function okCb() {
      // User clicked "Yes"
      $.ajax({
        url: "/people/delete",
        type: "POST",
        data: { id: personId },
        dataType: "json",
        success: function (response) {
          if (response.success) {
            Notiflix.Report.success("Deleted!", response.message, "OK");
            loadPersons(); // Refresh table
          } else {
            Notiflix.Report.failure("Error!", response.message, "OK");
          }
        },
        error: function (err) {
          Notiflix.Report.failure(
            "Failed!",
            "Something went wrong. Check console.",
            "OK"
          );
          console.error("Delete failed:", err);
        },
      });
    },
    function cancelCb() {
      // User clicked "Cancel"
      Notiflix.Report.info("Cancelled", "Delete action was cancelled", "OK");
    }
  );
});

// setting up
