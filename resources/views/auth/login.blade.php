<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem BKK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #ffffff);
        }

        .card-shadow {
            box-shadow: 0 10px 25px -10px #000000;
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #05679b);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px -2px rgba(49, 128, 255, 0.4);
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .slide-down {
            animation: slideDown 0.4s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); height: 0; }
            to { opacity: 1; transform: translateY(0); height: auto; }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl card-shadow overflow-hidden fade-in">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 text-white text-center">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-graduation-cap text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold">Selamat Datang</h1>
        </div>

        <!-- Form Login -->
        <div class="p-6">
            <!-- Tampilkan error messages dari Laravel -->
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        <span class="text-sm text-red-700">
                            {{ $errors->first() }}
                        </span>
                    </div>
                </div>
            @endif

            @if(session('status'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span class="text-sm text-green-700">
                            {{ session('status') }}
                        </span>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <!-- Username (Email atau NIS) -->
                <div class="mb-5">
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-blue-500"></i>Email atau NIS
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        required
                        autofocus
                        value="{{ old('username') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                        placeholder="company@email.com atau 12345"
                    >
                    @error('username')
                        <div class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Tahun Masuk & Keluar (hanya untuk student) -->
                <div id="tahun-fields" class="mb-5 overflow-hidden {{ old('username') && is_numeric(old('username')) ? '' : 'hidden' }} slide-down">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="year_entry" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar-alt mr-2 text-blue-500"></i>Tahun Masuk
                            </label>
                            <input
                                id="year_entry"
                                name="year_entry"
                                type="number"
                                min="2000"
                                max="2030"
                                value="{{ old('year_entry') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                                placeholder="2020"
                            >
                            @error('year_entry')
                                <div class="text-red-500 text-xs mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div>
                            <label for="year_released" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar-check mr-2 text-blue-500"></i>Tahun Lulus
                            </label>
                            <input
                                id="year_released"
                                name="year_released"
                                type="number"
                                min="2000"
                                max="2030"
                                value="{{ old('year_released') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                                placeholder="2023"
                            >
                            @error('year_released')
                                <div class="text-red-500 text-xs mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-blue-500"></i>Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                        placeholder="Masukkan password"
                    >
                    @error('password')
                        <div class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Role Detection Info -->
                <div id="role-info" class="mb-4 p-3 bg-blue-50 rounded-lg border border-blue-200 {{ old('username') ? '' : 'hidden' }}">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                        <span class="text-sm text-blue-700 font-medium" id="role-text">
                            @if(old('username') && is_numeric(old('username')))
                                Login sebagai <strong>Student</strong> - Akan diarahkan ke Dashboard Student
                            @elseif(old('username') && str_contains(old('username'), '@'))
                                Login sebagai <strong>Company</strong> - Akan diarahkan ke Dashboard Company
                            @endif
                        </span>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-6">
                    <a class="text-sm text-blue-600 hover:text-blue-800 font-medium transition duration-200 flex items-center" href="{{ route('register') }}">
                        <i class="fas fa-user-plus mr-2"></i>
                        Belum punya akun?
                    </a>
                    <button type="submit" class="btn-primary text-white font-medium py-3 px-6 rounded-lg flex items-center">
                        <span id="button-text">
                            @if(old('username') && is_numeric(old('username')))
                                Masuk Student
                            @elseif(old('username') && str_contains(old('username'), '@'))
                                Masuk Company
                            @else
                                Masuk
                            @endif
                        </span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const usernameInput = document.getElementById('username');
        const tahunFields = document.getElementById('tahun-fields');
        const roleInfo = document.getElementById('role-info');
        const roleText = document.getElementById('role-text');
        const buttonText = document.getElementById('button-text');

        // Deteksi role berdasarkan input username - SESUAI CONTROLLER
        usernameInput.addEventListener('input', function() {
            const value = usernameInput.value.trim();

            // Jika NIS = semua angka (student) - SESUAI CONTROLLER
            if (/^\d+$/.test(value)) {
                tahunFields.classList.remove('hidden');
                tahunFields.classList.add('slide-down');
                roleInfo.classList.remove('hidden');
                roleText.textContent = 'Login sebagai Student - Akan diarahkan ke Dashboard Student';
                buttonText.textContent = 'Masuk Student';
            }
            // Jika email (company) - SESUAI CONTROLLER
            else if (value.includes('@')) {
                tahunFields.classList.add('hidden');
                roleInfo.classList.remove('hidden');
                roleText.textContent = 'Login sebagai Company - Akan diarahkan ke Dashboard Company';
                buttonText.textContent = 'Masuk Company';
            }
            // Input lainnya
            else {
                tahunFields.classList.add('hidden');
                roleInfo.classList.add('hidden');
                buttonText.textContent = 'Masuk';
            }
        });

        // Preserve state setelah form submit dengan error
        document.addEventListener('DOMContentLoaded', function() {
            // Jika ada error dan username sudah terisi, tampilkan field tahun jika numeric
            if (usernameInput.value && /^\d+$/.test(usernameInput.value)) {
                tahunFields.classList.remove('hidden');
                roleInfo.classList.remove('hidden');
                roleText.textContent = 'Login sebagai Student - Akan diarahkan ke Dashboard Student';
                buttonText.textContent = 'Masuk Student';
            }
        });

        // Animasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.querySelector('.fade-in').style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>
