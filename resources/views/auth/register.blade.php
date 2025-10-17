<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem BKK</title>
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
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #1d4ed8 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px -2px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px -2px rgba(16, 185, 129, 0.4);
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

        .tab-active {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
        }

        .tab-inactive {
            background: #f3f4f6;
            color: #6b7280;
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl card-shadow overflow-hidden fade-in">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 text-white text-center">
        <!-- Hapus div lingkaran putih transparan -->
        <h1 class="text-2xl font-bold">Registrasi Perusahaan</h1>
    </div>

        <!-- Form Register -->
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

            <!-- Form Company (Default) -->
            <form method="POST" action="{{ route('register') }}" id="company-form">
                @csrf
                <input type="hidden" name="role" value="company">

                <!-- Nama Perusahaan -->
                <div class="mb-4">
                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Perusahaan
                    </label>
                    <input
                        id="company_name"
                        name="company_name"
                        type="text"
                        required
                        autofocus
                        value="{{ old('company_name') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                        placeholder="PT. Contoh Perusahaan"
                    >
                    @error('company_name')
                        <div class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Bidang Usaha -->
                <div class="mb-4">
                    <label for="business_field" class="block text-sm font-medium text-gray-700 mb-2">
                        Bidang Usaha
                    </label>
                    <input
                        id="business_field"
                        name="business_field"
                        type="text"
                        required
                        value="{{ old('business_field') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                        placeholder="Teknologi, Perdagangan, dll"
                    >
                    @error('business_field')
                        <div class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Alamat -->
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat
                    </label>
                    <input
                        id="address"
                        name="address"
                        type="text"
                        required
                        value="{{ old('address') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                        placeholder="Alamat lengkap perusahaan"
                    >
                    @error('address')
                        <div class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="company_email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>
                    <input
                        id="company_email"
                        name="email"
                        type="email"
                        required
                        value="{{ old('email') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                        placeholder="company@email.com"
                    >
                    @error('email')
                        <div class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="company_password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>
                    <input
                        id="company_password"
                        name="password"
                        type="password"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                        placeholder="Minimal 8 karakter"
                    >
                    @error('password')
                        <div class="text-red-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="company_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password
                    </label>
                    <input
                        id="company_password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 input-focus transition duration-200"
                        placeholder="Ulangi password"
                    >
                </div>

                <div class="flex items-center justify-between mt-6">
                    <a class="text-sm text-blue-600 hover:text-blue-800 font-medium transition duration-200 flex items-center" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Sudah punya akun?
                    </a>
                    <button type="submit" class="btn-primary text-white font-medium py-3 px-6 rounded-lg flex items-center">
                        Daftar Perusahaan
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>


    <script>
        const tabCompany = document.getElementById('tab-company');
        const tabStudent = document.getElementById('tab-student');
        const companyForm = document.getElementById('company-form');
        const studentForm = document.getElementById('student-form');

        // Tab switching functionality
        tabCompany.addEventListener('click', function() {
            tabCompany.classList.remove('tab-inactive');
            tabCompany.classList.add('tab-active');
            tabStudent.classList.remove('tab-active');
            tabStudent.classList.add('tab-inactive');

            companyForm.classList.remove('hidden');
            studentForm.classList.add('hidden');
        });

        tabStudent.addEventListener('click', function() {
            tabStudent.classList.remove('tab-inactive');
            tabStudent.classList.add('tab-active');
            tabCompany.classList.remove('tab-active');
            tabCompany.classList.add('tab-inactive');

            studentForm.classList.remove('hidden');
            companyForm.classList.add('hidden');
        });

        // Preserve tab state jika ada error
        document.addEventListener('DOMContentLoaded', function() {
            const role = "{{ old('role', 'company') }}";

            if (role === 'student') {
                tabStudent.click();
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
