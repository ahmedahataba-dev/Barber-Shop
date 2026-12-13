var boxes = document.querySelectorAll('.haircut-item input, input[name="barber"]');

        function getSelected() {
            var checked = document.querySelectorAll('.haircut-item input:checked, input[name="barber"]:checked');
            return Array.from(checked).map(function (c) {
                var label = c.closest('label');
                var nameElement = label.querySelector('.haircut-name, .barber_des h2');
                return {
                    group: c.name,
                    name: nameElement ? nameElement.textContent.trim() : c.value,
                    price: Number(c.dataset.price)
                };
            });
        }

        function getTotal() {
            return getSelected().reduce(function (sum, s) { return sum + s.price; }, 0);
        }

        function updatePaymentSummary() {
            var selected = getSelected();
            var items = document.getElementById('payment-items');
            var total = document.getElementById('total-price');

            if (items) {
                items.replaceChildren();
                if (selected.length) {
                    selected.forEach(function (item) {
                        var row = document.createElement('div');
                        var name = document.createElement('span');
                        var price = document.createElement('strong');

                        row.className = 'summary-item';
                        name.textContent = item.name;
                        price.textContent = item.price + ' EGP';
                        row.append(name, price);
                        items.appendChild(row);
                    });
                } else {
                    var emptyMessage = document.createElement('p');
                    emptyMessage.className = 'empty-cart';
                    emptyMessage.textContent = 'Choose a service to see it here.';
                    items.appendChild(emptyMessage);
                }
            }
            if (total) total.textContent = getTotal() + ' EGP';
            var hiddenTotal = document.getElementById('hidden_total_price');
            if (hiddenTotal) hiddenTotal.value = getTotal();
        }

        boxes.forEach(function (box) {
            box.addEventListener('change', updatePaymentSummary);
        });

        updatePaymentSummary();
        // Ahmed hossam here

        const reservationSteps = [
            document.getElementById('haircutStep'),
            document.getElementById('beardStep'),
            document.getElementById('barberStep'),
            document.getElementById('bookingStep')
        ];

        function showReservationStep(stepToShow) {
            reservationSteps.forEach(function (step) {
                step.hidden = step !== stepToShow;
            });

            stepToShow.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        document.querySelectorAll('input[name="haircut"]').forEach(function (input) {
            input.addEventListener('change', function () {
                showReservationStep(document.getElementById('beardStep'));
            });
        });

        document.querySelectorAll('input[name="beard"]').forEach(function (input) {
            input.addEventListener('change', function () {
                showReservationStep(document.getElementById('barberStep'));
            });
        });

        document.querySelectorAll('input[name="barber"]').forEach(function (input) {
            input.addEventListener('change', function () {
                showReservationStep(document.getElementById('bookingStep'));
            });
        });

(() => {
        const MONTHS = [
            "January", "February", "March", "April", "May", "June",
            "July", "August", "September", "October", "November", "December"
        ];
        const MORNING_SLOTS = [
            "9:00 AM", "9:30 AM", "10:00 AM", "10:30 AM",
            "11:00 AM", "11:30 AM", "12:00 PM", "12:30 PM",
            "1:00 PM", "1:30 PM", "2:00 PM", "2:30 PM"
        ];
        const EVENING_SLOTS = [
            "3:00 PM", "3:30 PM", "4:00 PM", "4:30 PM",
            "5:00 PM", "5:30 PM", "6:00 PM", "6:30 PM",
            "7:00 PM", "7:30 PM", "8:00 PM", "8:30 PM",
            "9:00 PM", "9:30 PM"
        ];

        function getToday() {
            const now = new Date();
            return new Date(now.getFullYear(), now.getMonth(), now.getDate());
        }

        let MIN_DATE = getToday();
        let selectedDate = getToday();
        let viewYear = selectedDate.getFullYear();
        let viewMonth = selectedDate.getMonth();
        let currentPeriod = "morning";
        let selectedSlot = null;

        const dateInput = document.getElementById("bookingDateInput");
        const monthSelect = document.getElementById("bookingMonthSelect");
        const yearSelect = document.getElementById("bookingYearSelect");
        const daysGrid = document.getElementById("bookingDaysGrid");
        const selectedDateTitle = document.getElementById("bookingSelectedDateTitle");
        const prevDayBtn = document.getElementById("bookingPrevDayBtn");
        const nextDayBtn = document.getElementById("bookingNextDayBtn");
        const morningBtn = document.getElementById("bookingMorningBtn");
        const eveningBtn = document.getElementById("bookingEveningBtn");
        const slotsGrid = document.getElementById("bookingSlotsGrid");
        const confirmBar = document.getElementById("bookingConfirmBar");
        const confirmSummary = document.getElementById("bookingConfirmSummary");
        const confirmBtn = document.getElementById("bookingConfirmBtn");
        const resetBtn = document.getElementById("bookingResetBtn");

        MONTHS.forEach((m, i) => {
            const opt = document.createElement("option");
            opt.value = i;
            opt.textContent = m;
            monthSelect.appendChild(opt);
        });

        function populateYearOptions() {
            const startYear = MIN_DATE.getFullYear();
            yearSelect.innerHTML = "";
            for (let y = startYear; y <= startYear + 6; y++) {
                const opt = document.createElement("option");
                opt.value = y;
                opt.textContent = y;
                yearSelect.appendChild(opt);
            }
        }

        populateYearOptions();

        function isBeforeMin(y, m, d) {
            return new Date(y, m, d) < MIN_DATE;
        }

        function isToday(date) {
            const today = getToday();
            return date.getFullYear() === today.getFullYear() &&
                date.getMonth() === today.getMonth() &&
                date.getDate() === today.getDate();
        }

        function slotMinutes(slot) {
            const match = slot.match(/^(\d{1,2}):(\d{2})\s(AM|PM)$/);
            if (!match) return -1;
            let hours = Number(match[1]) % 12;
            if (match[3] === "PM") hours += 12;
            return hours * 60 + Number(match[2]);
        }

        function isPastSlot(slot) {
            if (!isToday(selectedDate)) return false;
            const now = new Date();
            return slotMinutes(slot) <= now.getHours() * 60 + now.getMinutes();
        }

        function formatInput(d) {
            const mm = String(d.getMonth() + 1).padStart(2, "0");
            const dd = String(d.getDate()).padStart(2, "0");
            return mm + "/" + dd + "/" + d.getFullYear();
        }

        function renderCalendar() {
            monthSelect.value = viewMonth;
            yearSelect.value = viewYear;
            daysGrid.innerHTML = "";

            const firstDay = new Date(viewYear, viewMonth, 1).getDay();
            const totalDays = new Date(viewYear, viewMonth + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {
            daysGrid.appendChild(document.createElement("div"));
            }

            for (let d = 1; d <= totalDays; d++) {
            const btn = document.createElement("button");
            btn.type = "button";
            btn.className = "day-btn";
            btn.textContent = d;

            if (isBeforeMin(viewYear, viewMonth, d)) {
                btn.disabled = true;
            } else {
                if (
                selectedDate.getFullYear() === viewYear &&
                selectedDate.getMonth() === viewMonth &&
                selectedDate.getDate() === d
                ) {
                btn.classList.add("selected");
                }
                if (isToday(new Date(viewYear, viewMonth, d))) {
                    btn.classList.add("today");
                    btn.setAttribute("aria-label", "Today, " + d);
                }
                btn.addEventListener("click", () => {
                selectedDate = new Date(viewYear, viewMonth, d);
                selectedSlot = null;
                updateAll();
                });
            }
            daysGrid.appendChild(btn);
            }
        }

 function renderSlots() {
            selectedDateTitle.textContent = selectedDate.toLocaleDateString("en-US", {
            weekday: "long", month: "long", day: "numeric"
            });
            dateInput.value = formatInput(selectedDate);
            const hiddenDate = document.getElementById("hidden_res_date");
            if (hiddenDate) {
                const mm = String(selectedDate.getMonth() + 1).padStart(2, "0");
                const dd = String(selectedDate.getDate()).padStart(2, "0");
                hiddenDate.value = selectedDate.getFullYear() + "-" + mm + "-" + dd;
            }

            const prevCheck = new Date(selectedDate);
            prevCheck.setDate(prevCheck.getDate() - 1);
            prevDayBtn.disabled = prevCheck < MIN_DATE;

            morningBtn.classList.toggle("active", currentPeriod === "morning");
            eveningBtn.classList.toggle("active", currentPeriod === "evening");
            morningBtn.setAttribute("aria-selected", currentPeriod === "morning");
            eveningBtn.setAttribute("aria-selected", currentPeriod === "evening");

            const activeSlots = currentPeriod === "morning" ? MORNING_SLOTS : EVENING_SLOTS;
            const selectedBarber = document.querySelector('input[name="barber"]:checked')?.value || "";
            const formattedDate = hiddenDate ? hiddenDate.value : "";
            //=====================Fetch (youssef)=====================================
            //doesnt allow choosing a booked time
            fetch(`Get_Booked_Slots.php?barber=${selectedBarber}&res_date=${formattedDate}`)
                .then(res => res.json())
                .then(bookedSlots => {
                    slotsGrid.innerHTML = "";
                    activeSlots.forEach((slot) => {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "slot-btn" + (selectedSlot === slot ? " selected" : "");
                    btn.textContent = slot;
                    if (bookedSlots.includes(slot) || isPastSlot(slot)) {
                        btn.disabled = true;
                        btn.style.opacity = "0.4";
                        btn.style.cursor = "not-allowed";
                        btn.textContent = slot + (bookedSlots.includes(slot) ? " (Booked)" : " (Passed)");
                    }
                    btn.addEventListener("click", () => {
                        selectedSlot = slot;
                        const hiddenTime = document.getElementById("hidden_res_time");
                        if (hiddenTime) hiddenTime.value = slot;
                        renderSlots();
                    });
                    slotsGrid.appendChild(btn);
                    });
                });

            if (selectedSlot) {
            confirmBar.style.display = "flex";
            confirmSummary.textContent = formatInput(selectedDate) + " · " + selectedSlot;
            } else {
            confirmBar.style.display = "none";
            }
        }

        function updateAll() {
            renderCalendar();
            renderSlots();
            
        }

        morningBtn.addEventListener("click", () => {
            if (currentPeriod === "morning") return;
            currentPeriod = "morning";
            selectedSlot = null;
            renderSlots();
        });

        eveningBtn.addEventListener("click", () => {
            if (currentPeriod === "evening") return;
            currentPeriod = "evening";
            selectedSlot = null;
            renderSlots();
        });

        monthSelect.addEventListener("change", (e) => {
            viewMonth = Number(e.target.value);
            renderCalendar();
        });

        yearSelect.addEventListener("change", (e) => {
            viewYear = Number(e.target.value);
            renderCalendar();
        });

        dateInput.addEventListener("input", (e) => {
            const match = e.target.value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
            if (!match) return;
            const m = parseInt(match[1], 10) - 1;
            const d = parseInt(match[2], 10);
            const y = parseInt(match[3], 10);
            const parsed = new Date(y, m, d);
            if (
            parsed.getFullYear() === y &&
            parsed.getMonth() === m &&
            parsed.getDate() === d &&
            !isBeforeMin(y, m, d)
            ) {
            selectedDate = parsed;
            viewYear = y;
            viewMonth = m;
            selectedSlot = null;
            renderCalendar();
            renderSlots();
            }
        });

        dateInput.addEventListener("blur", () => {
            dateInput.value = formatInput(selectedDate);
        });

        prevDayBtn.addEventListener("click", () => {
            const prev = new Date(selectedDate);
            prev.setDate(prev.getDate() - 1);
            if (prev >= MIN_DATE) {
            selectedDate = prev;
            viewYear = prev.getFullYear();
            viewMonth = prev.getMonth();
            selectedSlot = null;
            updateAll();
            }
        });

        nextDayBtn.addEventListener("click", () => {
            const next = new Date(selectedDate);
            next.setDate(next.getDate() + 1);
            selectedDate = next;
            viewYear = next.getFullYear();
            viewMonth = next.getMonth();
            selectedSlot = null;
            updateAll();
        });

        resetBtn.addEventListener("click", () => {
            selectedDate = getToday();
            viewYear = selectedDate.getFullYear();
            viewMonth = selectedDate.getMonth();
            selectedSlot = null;
            updateAll();
        });

        confirmBtn.addEventListener("click", () => {
            confirmSummary.textContent = "Booked: " + selectedDateTitle.textContent + " at " + selectedSlot;
        });

        function syncCalendarToToday() {
            const today = getToday();
            if (today.getTime() !== MIN_DATE.getTime()) {
                MIN_DATE = today;
                if (selectedDate < MIN_DATE) {
                    selectedDate = today;
                    selectedSlot = null;
                }
                viewYear = selectedDate.getFullYear();
                viewMonth = selectedDate.getMonth();
                populateYearOptions();
                updateAll();
            } else if (selectedSlot && isPastSlot(selectedSlot)) {
                selectedSlot = null;
                const hiddenTime = document.getElementById("hidden_res_time");
                if (hiddenTime) hiddenTime.value = "";
                renderSlots();
            }
        }

        updateAll();
        window.addEventListener("focus", syncCalendarToToday);
        document.addEventListener("visibilitychange", () => {
            if (!document.hidden) syncCalendarToToday();
        });
        window.setInterval(syncCalendarToToday, 60000);
        
        document.querySelectorAll('input[name="barber"]').forEach(radio => {
            radio.addEventListener("change", renderSlots);//reload available time for barber when choosing another one
        });
        })();

function TakeInfo(event){
   
    var fd = new FormData();
    const selectedRadio = document.querySelector('input[name="haircut"]:checked');
    fd.append("haircut", selectedRadio?.value ?? "");
    const selectedBeardRadio = document.querySelector('input[name="beard"]:checked');
    fd.append("beard", selectedBeardRadio?.value ?? "");

    const label = selectedRadio?.closest(".haircut-item");
    const price = parseInt(label?.querySelector(".haircut-price")?.getAttribute("value") ?? "0", 10) || 0;

    
    const beardprice = parseInt(selectedBeardRadio?.dataset.price ?? "0", 10) || 0;
    var totalprice = price + beardprice;
    fd.append("totalprice", totalprice);

    console.log({ price, beardprice, totalprice });

    
}
