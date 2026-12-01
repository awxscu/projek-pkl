<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Logbook Kapal Pertamina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/pertamina.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="dashboard-body">
    @yield('navbar')

    <main class="dashboard-content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Dynamic Time-Based Greeting
            const greetingEl = document.getElementById('welcomeGreetingTitle');
            if (greetingEl) {
                const hour = new Date().getHours();
                let greeting = 'Selamat ';
                if (hour >= 4 && hour < 11) {
                    greeting += 'Pagi';
                } else if (hour >= 11 && hour < 15) {
                    greeting += 'Siang';
                } else if (hour >= 15 && hour < 18.5) {
                    greeting += 'Sore';
                } else {
                    greeting += 'Malam';
                }
                
                const textContent = greetingEl.textContent.trim();
                const userName = textContent.replace('Selamat Datang,', '').trim();
                
                greetingEl.textContent = `${greeting}, ${userName}`;
            }

            const toggle = document.getElementById('navToggle');
            const menu = document.getElementById('navMenu');
            if (toggle && menu) {
                toggle.addEventListener('click', () => menu.classList.toggle('show'));
            }

            // Handle global settings form submission
            const settingsForm = document.getElementById('settingsForm');
            if (settingsForm) {
                settingsForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    
                    const old_password = document.getElementById('old_password').value;
                    const new_password = document.getElementById('new_password').value;
                    const confirm_password = document.getElementById('confirm_password').value;
                    
                    fetch('{{ route("profile.update-password") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ old_password, new_password, confirm_password })
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw new Error(err.message || 'Gagal mengubah password'); });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            settingsForm.reset();
                            const modalEl = document.getElementById('settingsModal');
                            const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                            if (modal) modal.hide();
                        }
                    })
                    .catch(error => {
                        alert(error.message);
                    });
                });
            }

            // Counter-Up Animation for Stat Values
            const counters = document.querySelectorAll('.stat-value-animate');
            counters.forEach(counter => {
                const targetText = counter.getAttribute('data-target');
                if (!targetText) return;
                
                const isFloat = targetText.includes(',');
                let target = parseFloat(targetText.replace(/\./g, '').replace(/,/g, '.'));
                if (isNaN(target)) target = 0;
                let start = 0;
                const duration = 1500; // ms
                const startTime = performance.now();
                
                const suffixEl = counter.querySelector('small') || counter.querySelector('span') || counter.querySelector('span.badge');
                const suffixHTML = suffixEl ? suffixEl.outerHTML : '';
                
                function updateNumber(now) {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const easeProgress = progress * (2 - progress);
                    const current = start + easeProgress * (target - start);
                    
                    let displayValue = '';
                    if (isFloat) {
                        displayValue = current.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 2 });
                    } else {
                        displayValue = Math.floor(current).toLocaleString('id-ID');
                    }
                    
                    if (suffixEl) {
                        counter.innerHTML = displayValue + ' ' + suffixHTML;
                    } else {
                        counter.textContent = displayValue;
                    }
                    
                    if (progress < 1) {
                        requestAnimationFrame(updateNumber);
                    } else {
                        if (suffixEl) {
                            counter.innerHTML = targetText + ' ' + suffixHTML;
                        } else {
                            counter.textContent = targetText;
                        }
                    }
                }
                requestAnimationFrame(updateNumber);
            });
        });
    </script>
    @stack('scripts')

    <!-- Settings Modal (Global) -->
    <div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-pertamina-blue" id="settingsModalLabel">
                        <i class="bi bi-gear-fill me-2"></i>Pengaturan Akun
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="settingsForm">
                    <div class="modal-body p-4">
                        <!-- Password Section -->
                        <h6 class="fw-bold text-pertamina-blue mb-3"><i class="bi bi-shield-lock-fill me-1"></i> Keamanan & Password</h6>
                        <div class="mb-3">
                            <label for="old_password" class="form-label">Password Lama</label>
                            <input type="password" class="form-control" id="old_password" placeholder="Masukkan password saat ini">
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="new_password" placeholder="Masukkan password baru">
                        </div>
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="confirm_password" placeholder="Ulangi password baru">
                        </div>
                        
                        <hr class="my-3">

                        <!-- Notifications Section -->
                        <h6 class="fw-bold text-pertamina-blue mb-3"><i class="bi bi-bell-fill me-1"></i> Preferensi Notifikasi</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="notify_email" checked>
                            <label class="form-check-label small" for="notify_email">
                                Kirim laporan pemakaian mingguan ke email resmi
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="notify_wa" checked>
                            <label class="form-check-label small" for="notify_wa">
                                Kirim status verifikasi logbook via WhatsApp
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer bg-light d-flex justify-content-end gap-2 px-4 py-3">
                        <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold" style="font-size: 0.85rem; border-radius: 8px;" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-pertamina px-4 py-2 fw-semibold" style="font-size: 0.85rem; border-radius: 8px;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
