<template>
  <div class="min-h-screen bg-[#F5F5F7] dark:bg-[#0D0F12] font-khmer flex flex-col lg:flex-row">
    <!-- LEFT PANEL: Brand & Features (matching /portal aesthetic) -->
    <div class="hidden lg:flex lg:w-1/2 xl:w-7/12 relative overflow-hidden bg-gradient-to-br from-[#0B57D0] via-[#0842A0] to-[#04246B] text-white flex-col justify-between select-none">
      <!-- Ambient Background Glow & Decorative Elements -->
      <div class="absolute -top-32 -left-32 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:28px_28px] opacity-50 pointer-events-none"></div>

      <!-- Content Area -->
      <div class="relative z-10 flex-1 flex flex-col justify-between p-10 xl:p-14">
        <!-- Top Left: Brand Header -->
        <div class="flex items-center gap-3.5 animate-fade-up">
          <div v-if="logoUrl" class="w-12 h-12 rounded-xl bg-gradient-to-tr from-white/30 to-white/10 flex items-center justify-center text-white shadow-soft border border-white/20">
            <img :src="logoUrl" alt="Logo" class="w-12 h-12 object-contain rounded-xl ring-1 ring-white/20 bg-white/10 backdrop-blur-md p-1.5 shadow-soft" @error="logoError">
          </div>
          <div v-else class="w-12 h-12 rounded-xl bg-gradient-to-tr from-white/30 to-white/10 flex items-center justify-center text-white shadow-soft border border-white/20">
            <i class="fa-solid fa-graduation-cap text-xl"></i>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h1 class="text-2xl font-bold tracking-tight text-white font-sans">portal sala</h1>
              <span class="px-2 py-0.5 rounded-full bg-white/15 text-white text-[10px] font-bold border border-white/20">2026</span>
            </div>
            <p class="text-xs text-blue-100/90 font-medium">{{ schoolName }} &bull; {{ schoolNameEn }}</p>
          </div>
        </div>

        <!-- Center Content: Hero -->
        <div class="my-auto py-6 space-y-8 max-w-xl">
          <!-- Hero Badge -->
          <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-md animate-fade-up animation-delay-100">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-xs font-semibold text-blue-100 tracking-wide">Secure Account Recovery</span>
          </div>

          <!-- Main Khmer Headline -->
          <div class="space-y-3 animate-fade-up animation-delay-200">
            <h2 class="text-3xl xl:text-4xl font-bold text-white leading-snug tracking-tight font-khmer">
              ភ្លេចពាក្យសម្ងាត់?
              <br>
              <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 via-indigo-200 to-emerald-200 font-extrabold">
                កំណត់ថ្មីដោយសុវត្ថិភាព
              </span>
            </h2>
            <p class="text-base text-blue-100/90 font-medium leading-relaxed font-khmer">
              ផ្ញើលេខកូដ OTP ៦ ខ្ទង់ ទៅកាន់អ៊ីមែលរបស់អ្នក ដើម្បីកំណត់ពាក្យសម្ងាត់ថ្មីដោយសុវត្ថិភាព និងងាយស្រួល។
            </p>
          </div>

          <!-- 3-Step Visual Guide -->
          <div class="space-y-3 animate-fade-up animation-delay-300">
            <div v-for="(step, index) in steps" :key="step.id" class="flex items-center gap-3.5 group p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 transition-all duration-300 hover:bg-white dark:hover:bg-white/[0.08]/15 hover:border-white/25">
              <div class="w-10 h-10 flex-shrink-0 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-blue-100 group-hover:bg-white dark:hover:bg-white/[0.08]/25 group-hover:border-white/30 group-hover:text-white transition-all duration-200">
                <span class="text-base font-bold">{{ index + 1 }}</span>
              </div>
              <div class="pt-0.5">
                <h3 class="text-sm font-semibold text-white font-khmer">{{ step.title }}</h3>
                <p class="text-xs text-blue-100/90 leading-relaxed font-khmer">{{ step.desc }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Bottom Bar -->
        <footer class="relative z-10 w-full px-10 xl:px-14 border-t border-white/15 bg-white/5 backdrop-blur-md flex items-center justify-between text-xs text-blue-100/70 shrink-0 py-4 animate-fade-up animation-delay-400">
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-shield-halved text-emerald-400 text-xs"></i>
            <span class="font-khmer">កូដ OTP មានសុពលភាព ៥ នាទី &bull; អាចប្រើប្រាស់តែម្តងគត់</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 text-emerald-300 font-semibold text-[11px]">
              <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
              ប្រព័ន្ធដំណើរការប្រក្រតី
            </span>
          </div>
        </footer>
      </div>
    </div>

    <!-- RIGHT PANEL: Apple ID / iCloud Style Recovery Card -->
    <div class="relative w-full lg:w-1/2 xl:w-5/12 flex-1 flex flex-col justify-between bg-[#F5F5F7] dark:bg-[#0D0F12] text-slate-800 dark:text-slate-100 min-h-[100dvh] lg:min-h-screen overflow-hidden overflow-y-auto selection:bg-brand-600 selection:text-white">
      <!-- Subtle Ambient Background Pattern -->
      <div class="absolute inset-0 overflow-hidden pointer-events-none select-none z-0">
        <div class="absolute inset-0 bg-[radial-gradient(rgba(11,87,208,0.04)_1px,transparent_1px)] [background-size:32px_32px] dark:[radial-gradient(rgba(255,255,255,0.02)_1px,transparent_1px)] dark:[background-size:32px_32px]"></div>
        <div class="absolute -top-24 -right-24 w-80 h-80 sm:w-96 sm:h-96 bg-[#0B57D0]/15 rounded-full blur-[90px] animate-blob"></div>
        <div class="absolute -bottom-28 -left-20 w-80 h-80 sm:w-96 sm:h-96 bg-[#0842A0]/15 rounded-full blur-[90px] animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 sm:w-80 sm:h-80 bg-[#10B981]/10 rounded-full blur-[100px] animate-blob animation-delay-4000"></div>
      </div>

      <!-- Mobile Top Bar: iOS Frosted Glass -->
      <div class="lg:hidden relative z-20 w-full px-4 sm:px-6 py-3 sm:py-3.5 bg-white/85 dark:bg-[#121418]/85 backdrop-blur-xl border-b border-zinc-200/70 dark:border-white/[0.08] flex items-center justify-between text-slate-800 dark:text-slate-100 shrink-0">
        <a href="/" class="flex items-center gap-2.5 min-w-0">
          <div v-if="logoUrl" class="w-8 h-8 sm:w-9 sm:h-9 object-contain rounded-xl ring-1 ring-zinc-200/70 dark:ring-white/10 bg-zinc-100/80 dark:bg-white/[0.05] p-0.5 shrink-0" @error="logoError">
            <img :src="logoUrl" alt="Logo">
          </div>
          <div v-else class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-tr from-[#0B57D0] to-[#0842A0] flex items-center justify-center text-white shadow-sm shrink-0 ring-1 ring-white/20">
            <i class="fa-solid fa-graduation-cap text-sm"></i>
          </div>
          <div class="min-w-0">
            <span class="text-sm sm:text-base font-bold font-sans tracking-tight block leading-tight">portal sala</span>
            <span class="block text-[10px] text-zinc-500 dark:text-zinc-400 leading-tight truncate max-w-[180px] sm:max-w-none">{{ schoolName }}</span>
          </div>
        </a>
        <a href="/portal" class="text-sm font-medium text-zinc-700 dark:text-zinc-200 flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-zinc-100 hover:bg-zinc-200 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] border border-zinc-200/80 dark:border-white/[0.1] shrink-0 transition active:scale-95">
          <i class="fa-solid fa-arrow-left text-[10px]"></i>
          <span>ត្រឡប់ទៅចូលប្រើ</span>
        </a>
      </div>

      <!-- Recovery Container -->
      <div class="relative z-10 flex-1 flex items-center justify-center p-4 sm:p-8 lg:p-10 my-auto">
        <div class="w-full max-w-sm sm:max-w-md space-y-6">
          <!-- Form Header -->
          <div class="space-y-3 text-center animate-fade-up">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-blue-50/90 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-200/60 dark:border-blue-400/20 text-xs font-semibold tracking-wide">
              <Lock class="w-3.5 h-3.5" />
              <span class="leading-relaxed font-khmer">កំណត់ពាក្យសម្ងាត់ថ្មីដោយសុវត្ថិភាព</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-white leading-snug font-khmer">
              {{ stepTitles[currentStep] }}
            </h2>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed font-khmer">
              {{ stepDescriptions[currentStep] }}
            </p>
          </div>

          <!-- Progress Indicator (3 Steps) -->
          <div class="flex items-center justify-center gap-2 animate-fade-up animation-delay-100">
            <div v-for="(_, index) in [0, 1, 2]" :key="index" class="flex items-center gap-1.5">
              <div 
                :class="[
                  'w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all',
                  index < currentStep ? 'bg-emerald-500 text-white' : index === currentStep ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'bg-zinc-200 dark:bg-zinc-700 text-zinc-500 dark:text-zinc-400'
                ]"
              >
                <Check v-if="index < currentStep" class="w-4 h-4" />
                <span v-else>{{ index + 1 }}</span>
              </div>
              <div v-if="index < 2" :class="['w-16 h-0.5 rounded-full transition-all', index < currentStep ? 'bg-emerald-500' : 'bg-zinc-200 dark:bg-zinc-700']"></div>
            </div>
          </div>

          <!-- Alert Notifications -->
          <Transition name="fade">
            <div v-if="toast.show" :class="[
              'p-4 rounded-2xl border flex items-start gap-3 shadow-sm animate-fade-in',
              toast.type === 'success' ? 'bg-emerald-50/80 dark:bg-emerald-500/15 border-emerald-200/80 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200' : 'bg-rose-50/80 dark:bg-rose-500/15 border-rose-200/80 dark:border-rose-500/30 text-rose-800 dark:text-rose-200'
            ]">
              <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5" :class="toast.type === 'success' ? 'bg-emerald-100/80 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400' : 'bg-rose-100/80 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400'">
                <Check v-if="toast.type === 'success'" class="w-4 h-4" />
                <AlertCircle v-else class="w-4 h-4" />
              </div>
              <div class="flex-1 text-xs sm:text-sm font-medium leading-relaxed font-khmer">{{ toast.message }}</div>
              <button type="button" @click="toast.show = false" class="text-slate-400 dark:text-zinc-500 hover:text-slate-600 dark:hover:text-slate-300 p-0.5"><X class="w-4 h-4" /></button>
            </div>
          </Transition>

          <!-- Step 1: Enter Email -->
          <div v-if="currentStep === 0" class="animate-fade-up animation-delay-200">
            <form @submit.prevent="handleSendOtp" class="space-y-5">
              <!-- Email Field -->
              <div class="space-y-1.5">
                <label for="email" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide font-khmer">
                  <span>អាសយដ្ឋានអ៊ីមែល (Email)</span>
                  <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <MailIcon class="w-5 h-5" />
                  </span>
                  <input
                    id="email"
                    type="email"
                    v-model="form.email"
                    autocomplete="email"
                    placeholder="name@school.edu.kh"
                    required
                    autofocus
                    class="w-full pl-10 pr-4 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                    :disabled="sending"
                  >
                </div>
                <p v-if="fieldErrors.email" class="text-[11px] text-rose-600 dark:text-rose-400 font-medium">{{ fieldErrors.email }}</p>
              </div>

              <!-- Admin Fallback Note -->
              <div class="p-3.5 bg-amber-50/80 dark:bg-amber-500/10 border border-amber-200/60 dark:border-amber-500/20 rounded-2xl text-center">
                <p class="text-[11px] text-amber-800 dark:text-amber-200 leading-relaxed font-khmer">
                  <strong>សូមយកចិត្តទុក៖</strong> ប្រសិនបើគណនីរបស់អ្នកមិនមានអ៊ីមែលក្នុងប្រព័ន្ធទេ សូមទាក់ទងការិយាល័យរដ្ឋបាលសាលាដើម្បីកំណត់ពាក្យសម្ងាត់ឡើងវិញ។
                </p>
              </div>

              <!-- Primary Submit Button -->
              <button
                type="submit"
                :disabled="sending || !form.email"
                class="relative overflow-hidden w-full h-12 bg-[#0071E3] hover:bg-[#0077ED] disabled:bg-blue-400 disabled:cursor-not-allowed active:scale-[0.99] text-white font-semibold rounded-xl shadow-md shadow-[#0071E3]/30 transition-all flex items-center justify-center gap-2 cursor-pointer group"
              >
                <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shimmer pointer-events-none"></span>
                <Loader2 v-if="sending" class="w-5 h-5 animate-spin" />
                <MailIcon v-else class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-0.5" />
                <span>{{ sending ? 'កំពុងផ្ញើ...' : 'ផ្ញើលេខកូដ OTP ទៅកាន់អ៊ីមែល' }}</span>
              </button>
            </form>
          </div>

          <!-- Step 2: Verify OTP -->
          <div v-if="currentStep === 1" class="animate-fade-up animation-delay-200">
            <!-- Email Display Chip -->
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-2xl bg-white dark:bg-zinc-900/80 border border-zinc-200/80 dark:border-white/10 shadow-sm text-center w-full max-w-xs mx-auto mb-4">
              <MailIcon class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" />
              <span class="truncate font-semibold text-zinc-900 dark:text-white text-sm">{{ maskedEmail }}</span>
              <button @click="goBackToEmail" type="button" class="text-blue-600 dark:text-blue-400 hover:underline font-bold text-[11px] ml-1 shrink-0">ប្តូរ</button>
            </div>

            <form @submit.prevent="handleVerifyOtp" class="space-y-5">
              <!-- OTP Input Boxes -->
              <div class="space-y-3">
                <div class="flex items-center justify-between text-xs">
                  <span class="font-bold text-zinc-700 dark:text-zinc-300 font-khmer">លេខកូដ OTP ៦ ខ្ទង់ <span class="text-rose-500">*</span></span>
                  <span class="text-[11px] text-zinc-500 dark:text-zinc-400 font-medium font-khmer flex items-center gap-1">
                    <Clock class="w-3.5 h-3.5" />
                    <span id="countdown-timer">{{ formatTime(timeLeft) }}</span>
                  </span>
                </div>

                <div class="flex items-center justify-center gap-1.5 sm:gap-2.5" ref="otpContainer">
                  <input
                    v-for="(_, i) in 6"
                    :key="i"
                    ref="otpInputs"
                    type="text"
                    maxlength="1"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    v-model="otpDigits[i]"
                    @input="handleOtpInput(i, $event)"
                    @keydown="handleOtpKeydown(i, $event)"
                    @paste="handleOtpPaste($event)"
                    @focus="handleOtpFocus(i)"
                    autocomplete="one-time-code"
                    class="otp-box w-11 h-13 sm:w-12 sm:h-14 text-center text-xl sm:text-2xl font-bold tabular-nums rounded-xl bg-zinc-100/80 dark:bg-white/[0.05] border-2 border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 focus:outline-none shadow-sm transition-all"
                    :class="[
                      otpDigits[i] ? 'bg-blue-50/50 dark:bg-blue-500/15 border-blue-500 text-blue-700 dark:text-blue-300' : '',
                      otpFilled === 6 ? 'animate-pulse-once' : ''
                    ]"
                    :disabled="verifying"
                  >
                </div>

                <div class="flex items-center justify-center gap-1.5 text-[11px] text-zinc-500 dark:text-zinc-400 pt-0.5 font-khmer">
                  <Clipboard class="w-3.5 h-3.5" />
                  <span>អាចចម្លង (Copy) រួចបិទភ្ជាប់ (Paste) លេខ ៦ ខ្ទង់ដោយផ្ទាល់</span>
                </div>
              </div>

              <!-- Verify Button -->
              <button
                type="submit"
                :disabled="verifying || otpFilled < 6"
                class="relative overflow-hidden w-full h-12 bg-[#0071E3] hover:bg-[#0077ED] disabled:bg-blue-400 disabled:cursor-not-allowed active:scale-[0.99] text-white font-semibold rounded-xl shadow-md shadow-[#0071E3]/30 transition-all flex items-center justify-center gap-2 cursor-pointer group"
              >
                <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shimmer pointer-events-none"></span>
                <Loader2 v-if="verifying" class="w-5 h-5 animate-spin" />
                <CheckCircle v-else class="w-5 h-5 transition-transform duration-200 group-hover:scale-105" />
                <span>{{ verifying ? 'កំពុងផ្ទៀងផ្ទាត់...' : 'ផ្ទៀងផ្ទាត់លេខកូដ OTP' }}</span>
              </button>

              <!-- Resend & Navigation Footer -->
              <div class="pt-4 border-t border-zinc-200/70 dark:border-white/[0.06] space-y-2.5 text-center">
                <div class="text-xs text-zinc-500 dark:text-zinc-400 flex items-center justify-center gap-1.5 flex-wrap font-khmer">
                  <span>មិនទាន់ទទួលបានកូដ?</span>
                  <button
                    type="button"
                    @click="handleResendOtp"
                    :disabled="resendCooldown > 0 || resending"
                    class="font-bold transition inline-flex items-center gap-1"
                    :class="resendCooldown > 0 || resending ? 'text-zinc-400 cursor-not-allowed' : 'text-blue-600 dark:text-blue-400 hover:underline cursor-pointer'"
                  >
                    <RotateCw :class="resending ? 'animate-spin' : ''" class="w-3.5 h-3.5" />
                    <span id="resend-text">
                      {{ resendCooldown > 0 ? `ផ្ញើម្តងទៀត (${resendCooldown}s)` : resending ? 'កំពុងផ្ញើ...' : 'ផ្ញើលេខកូដម្តងទៀត' }}
                    </span>
                  </button>
                </div>

                <div>
                  <button type="button" @click="goBackToEmail" class="text-[11px] font-semibold text-zinc-400 dark:text-zinc-500 hover:text-blue-600 dark:hover:text-blue-400 inline-flex items-center gap-1 transition font-khmer">
                    <ArrowLeft class="w-3.5 h-3.5" />
                    <span>ប្តូរអាសយដ្ឋានអ៊ីមែលផ្សេង</span>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <!-- Step 3: Set New Password -->
          <div v-if="currentStep === 2" class="animate-fade-up animation-delay-200">
            <form @submit.prevent="handleResetPassword" class="space-y-5">
              <!-- New Password -->
              <div class="space-y-1.5">
                <label for="newPassword" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide font-khmer">
                  <span>ពាក្យសម្ងាត់ថ្មី</span>
                  <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <Lock class="w-5 h-5" />
                  </span>
                  <input
                    id="newPassword"
                    :type="showNewPassword ? 'text' : 'password'"
                    v-model="form.newPassword"
                    autocomplete="new-password"
                    placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                    required
                    minlength="8"
                    class="w-full pl-10 pr-14 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                    :disabled="resetting"
                  >
                  <button
                    type="button"
                    @click="showNewPassword = !showNewPassword"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 hover:bg-zinc-200/70 dark:hover:bg-white/10 rounded-full p-1.5 transition-colors focus:outline-none cursor-pointer"
                    :title="showNewPassword ? 'លាក់' : 'បង្ហាញ'"
                  >
                    <EyeOff v-if="showNewPassword" class="w-5 h-5" />
                    <Eye v-else class="w-5 h-5" />
                  </button>
                </div>
              </div>

              <!-- Password Strength Meter -->
              <div v-if="form.newPassword" class="pt-1.5 space-y-1.5">
                <div class="flex items-center justify-between text-[11px]">
                  <span class="text-zinc-500 dark:text-zinc-400 font-khmer">កម្រិតសុវត្ថិភាព:</span>
                  <span class="font-semibold" :class="strengthTextColor">{{ strengthText }}</span>
                </div>
                <div class="w-full h-1.5 bg-zinc-200/60 dark:bg-white/[0.08] rounded-full overflow-hidden flex gap-1">
                  <div
                    v-for="step in 4"
                    :key="step"
                    class="h-full flex-1 rounded-full transition-all duration-300"
                    :class="step <= strengthScore ? strengthBarColor : 'bg-zinc-300/60 dark:bg-white/[0.12]'"
                  ></div>
                </div>
                <div class="grid grid-cols-2 gap-1 text-[10px] text-zinc-500 dark:text-zinc-400 pt-1 font-khmer">
                  <div class="flex items-center gap-1" :class="form.newPassword.length >= 8 ? 'text-emerald-600 dark:text-emerald-400 font-semibold' : ''">
                    <Check v-if="form.newPassword.length >= 8" class="w-3 h-3 text-emerald-500" />
                    <span v-else class="w-1.5 h-1.5 rounded-full bg-zinc-300/60 dark:bg-white/[0.12] inline-block"></span>
                    <span>យ៉ាងតិច ៨ ខ្ទង់</span>
                  </div>
                  <div class="flex items-center gap-1" :class="/[A-Z]/.test(form.newPassword) ? 'text-emerald-600 dark:text-emerald-400 font-semibold' : ''">
                    <Check v-if="/[A-Z]/.test(form.newPassword)" class="w-3 h-3 text-emerald-500" />
                    <span v-else class="w-1.5 h-1.5 rounded-full bg-zinc-300/60 dark:bg-white/[0.12] inline-block"></span>
                    <span>អក្សរធំ (A-Z)</span>
                  </div>
                  <div class="flex items-center gap-1" :class="/[a-z]/.test(form.newPassword) ? 'text-emerald-600 dark:text-emerald-400 font-semibold' : ''">
                    <Check v-if="/[a-z]/.test(form.newPassword)" class="w-3 h-3 text-emerald-500" />
                    <span v-else class="w-1.5 h-1.5 rounded-full bg-zinc-300/60 dark:bg-white/[0.12] inline-block"></span>
                    <span>អក្សរតូច (a-z)</span>
                  </div>
                  <div class="flex items-center gap-1" :class="/[0-9]/.test(form.newPassword) ? 'text-emerald-600 dark:text-emerald-400 font-semibold' : ''">
                    <Check v-if="/[0-9]/.test(form.newPassword)" class="w-3 h-3 text-emerald-500" />
                    <span v-else class="w-1.5 h-1.5 rounded-full bg-zinc-300/60 dark:bg-white/[0.12] inline-block"></span>
                    <span>មានលេខ (0-9)</span>
                  </div>
                </div>
              </div>

              <!-- Confirm New Password -->
              <div class="space-y-1.5">
                <label for="confirmPassword" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 tracking-wide font-khmer">
                  <span>ផ្ទៀងផ្ទាត់ពាក្យសម្ងាត់ថ្មី</span>
                  <span class="text-rose-500">*</span>
                </label>
                <div class="relative group">
                  <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400 dark:text-zinc-500 group-focus-within:text-blue-500 transition-colors duration-200">
                    <Lock class="w-5 h-5" />
                  </span>
                  <input
                    id="confirmPassword"
                    :type="showConfirmPassword ? 'text' : 'password'"
                    v-model="form.confirmPassword"
                    autocomplete="new-password"
                    placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                    required
                    minlength="8"
                    class="w-full pl-10 pr-14 h-12 bg-zinc-100/80 dark:bg-white/[0.05] border border-zinc-200/80 dark:border-white/[0.08] focus:bg-white dark:focus:bg-zinc-900 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15 rounded-xl text-sm font-medium text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 transition-all shadow-sm"
                    :class="[
                      passwordMismatch ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500/15' : 'focus:border-blue-500',
                      passwordMatchSuccess ? 'border-emerald-300 bg-emerald-50/80 dark:bg-emerald-500/10' : ''
                    ]"
                    :disabled="resetting"
                  >
                  <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1">
                    <Check v-if="passwordMatchSuccess" class="w-5 h-5 text-emerald-500" />
                    <button
                      type="button"
                      @click="showConfirmPassword = !showConfirmPassword"
                      class="p-1.5 rounded-full text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 hover:bg-zinc-200/70 dark:hover:bg-white/10 transition-colors"
                      :title="showConfirmPassword ? 'លាក់' : 'បង្ហាញ'"
                    >
                      <EyeOff v-if="showConfirmPassword" class="w-5 h-5" />
                      <Eye v-else class="w-5 h-5" />
                    </button>
                  </div>
                </div>
                <p v-if="passwordMismatch" class="text-[11px] text-rose-600 dark:text-rose-400 font-medium font-khmer">
                  ពាក្យសម្ងាត់ផ្ទៀងផ្ទាត់មិនត្រូវគ្នាជាមួយពាក្យសម្ងាត់ថ្មីឡើយ
                </p>
              </div>

              <!-- Save Button -->
              <button
                type="submit"
                :disabled="resetting || !canSubmit"
                class="relative overflow-hidden w-full h-12 bg-[#0071E3] hover:bg-[#0077ED] disabled:bg-blue-400 disabled:cursor-not-allowed active:scale-[0.99] text-white font-semibold rounded-xl shadow-md shadow-[#0071E3]/30 transition-all flex items-center justify-center gap-2 cursor-pointer group"
              >
                <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shimmer pointer-events-none"></span>
                <Loader2 v-if="resetting" class="w-5 h-5 animate-spin" />
                <CheckCircle2 v-else class="w-5 h-5 transition-transform duration-200 group-hover:scale-105" />
                <span>{{ resetting ? 'កំពុងរក្សាទុក...' : 'រក្សាទុកពាក្យសម្ងាត់ថ្មី' }}</span>
              </button>
            </form>
          </div>

          <!-- Back to Portal Link (on every step) -->
          <div class="pt-4 border-t border-zinc-200/70 dark:border-white/[0.06] text-center animate-fade-up animation-delay-300">
            <a href="/portal" class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 hover:text-blue-600 dark:hover:text-blue-400 inline-flex items-center gap-1.5 transition font-khmer">
              <ArrowLeft class="w-3.5 h-3.5" />
              <span>← ត្រឡប់ទៅចូលប្រើប្រព័ន្ធ</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Footer & Branding -->
      <footer class="relative z-10 w-full py-3.5 sm:py-0 px-4 sm:px-8 border-t border-zinc-200/70 dark:border-white/[0.06] bg-white/60 dark:bg-[#0D0F12]/60 backdrop-blur-md flex items-center justify-center sm:justify-between sm:h-16 text-xs text-zinc-400 dark:text-zinc-500 shrink-0 animate-fade-up animation-delay-400">
        <p class="hidden sm:block font-medium text-zinc-600 dark:text-zinc-400 text-xs font-khmer">
          &copy; 2026 portal sala &bull; {{ schoolName }}
        </p>
        <p class="text-[11px] text-zinc-400 dark:text-zinc-500 text-center sm:text-right font-khmer">
          Developed by <span class="font-semibold text-zinc-600 dark:text-zinc-400">Phy Sophavat</span>
        </p>
      </footer>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import axios from 'axios';
import {
  Lock,
  MailIcon,
  Eye,
  EyeOff,
  Check,
  AlertCircle,
  X,
  Loader2,
  CheckCircle,
  CheckCircle2,
  Clock,
  Clipboard,
  RotateCw,
  ArrowLeft
} from 'lucide-vue-next';

const schoolName = ref('សាលារៀន ជំនាន់ថ្មី');
const schoolNameEn = ref('New Generation School');
const logoUrl = ref('');

const currentStep = ref(0); // 0: Email, 1: OTP, 2: New Password

const stepTitles = [
  'បញ្ចូលអ៊ីមែលរបស់អ្នក',
  'ផ្ទៀងផ្ទាត់លេខកូដ OTP',
  'កំណត់ពាក្យសម្ងាត់ថ្មី'
];

const stepDescriptions = [
  'យើងនឹងផ្ញើលេខកូដ ៦ ខ្ទង់ ទៅកាន់អ៊ីមែលរបស់អ្នក',
  'វាយលេខកូដ OTP ៦ ខ្ទង់ ដែលត្រូវផ្ញើទៅកាន់អ៊ីមែលរបស់អ្នក',
  'បង្កើតពាក្យសម្ងាត់ថ្មីដែលមានសុវត្ថិភាពខ្ពស់សម្រាប់គណនីរបស់អ្នក'
];

const steps = [
  { id: 1, title: 'បញ្ចូលអ៊ីមែល', desc: 'យើងនឹងផ្ញើលេខកូដ OTP ៦ ខ្ទង់ ទៅកាន់អ៊ីមែលរបស់អ្នក' },
  { id: 2, title: 'ផ្ទៀងផ្ទាត់ OTP', desc: 'វាយលេខកូដ ៦ ខ្ទង់ ដែលត្រូវផ្ញើមកកាន់អ្នក' },
  { id: 3, title: 'កំណត់ពាក្យថ្មី', desc: 'បង្កើតពាក្យសម្ងាត់សុវត្ថិភាពសម្រាប់គណនី' }
];

// Form data
const form = ref({
  email: '',
  newPassword: '',
  confirmPassword: '',
});

// Step 1 state
const sending = ref(false);
const fieldErrors = ref({});

// Step 2 state
const otpDigits = ref(['', '', '', '', '', '']);
const otpInputs = ref([]);
const verifying = ref(false);
const timeLeft = ref(300); // 5 minutes
const resendCooldown = ref(0);
const resending = ref(false);
let countdownTimer = null;
let resendTimer = null;

// Step 3 state
const showNewPassword = ref(false);
const showConfirmPassword = ref(false);
const resetting = ref(false);

const toast = ref({ show: false, type: 'success', message: '' });

// Computed
const otpFilled = computed(() => otpDigits.value.filter(d => d).length);

const maskedEmail = computed(() => {
  if (!form.value.email) return '';
  const [local, domain] = form.value.email.split('@');
  if (!local || local.length <= 2) return form.value.email;
  const masked = local[0] + '*'.repeat(local.length - 2) + local[local.length - 1];
  return `${masked}@${domain}`;
});

const passwordMismatch = computed(() => {
  return form.value.newPassword && form.value.confirmPassword && form.value.newPassword !== form.value.confirmPassword;
});

const passwordMatchSuccess = computed(() => {
  return form.value.newPassword && form.value.confirmPassword && form.value.newPassword === form.value.confirmPassword;
});

const strengthScore = computed(() => {
  const p = form.value.newPassword;
  if (!p) return 0;
  let score = 0;
  if (p.length >= 8) score++;
  if (/[A-Z]/.test(p)) score++;
  if (/[a-z]/.test(p)) score++;
  if (/[0-9]/.test(p)) score++;
  return score;
});

const strengthText = computed(() => {
  switch (strengthScore.value) {
    case 0: return 'ខ្សោយខ្លាំង (Too Weak)';
    case 1: return 'ខ្សោយ (Weak)';
    case 2: return 'មធ្យម (Medium)';
    case 3: return 'រឹងមាំ (Strong)';
    case 4: return 'រឹងមាំខ្លាំង (Very Strong)';
  }
});

const strengthTextColor = computed(() => {
  switch (strengthScore.value) {
    case 0: return 'text-rose-500 dark:text-rose-400';
    case 1: return 'text-rose-500 dark:text-rose-400';
    case 2: return 'text-amber-500 dark:text-amber-400';
    case 3: return 'text-emerald-600 dark:text-emerald-400';
    case 4: return 'text-blue-600 dark:text-blue-400';
  }
});

const strengthBarColor = computed(() => {
  switch (strengthScore.value) {
    case 0: return 'bg-rose-500';
    case 1: return 'bg-rose-500';
    case 2: return 'bg-amber-500';
    case 3: return 'bg-emerald-500';
    case 4: return 'bg-blue-600';
  }
});

const canSubmit = computed(() => {
  return form.value.newPassword &&
         form.value.newPassword.length >= 8 &&
         form.value.newPassword === form.value.confirmPassword;
});

// Methods
const showToast = (message, type = 'success') => {
  toast.value = { show: true, type, message };
  setTimeout(() => { toast.value.show = false; }, 5000);
};

const logoError = () => {
  logoUrl.value = '/images/logo.png';
};

// Step 1: Send OTP
const handleSendOtp = async () => {
  fieldErrors.value = {};
  if (!form.value.email) {
    fieldErrors.value.email = 'សូមបញ្ចូលអ៊ីមែលរបស់អ្នក';
    return;
  }

  sending.value = true;
  try {
    const res = await axios.post('/api/forgot-password/send-otp', {
      email: form.value.email.toLowerCase().trim()
    });

    if (res.data.success) {
      showToast(res.data.message || 'លេខកូដ OTP ត្រូវបានផ្ញើទៅកាន់អ៊ីមែលរបស់អ្នករួចរាល់!');
      currentStep.value = 1;
      startCountdown();
      startResendCooldown();
    } else {
      fieldErrors.value.email = res.data.message || 'មិនអាចផ្ញើ OTP បានទេ';
      if (res.data.retry_after) {
        resendCooldown.value = res.data.retry_after;
        startResendCooldown();
      }
    }
  } catch (err) {
    const message = err.response?.data?.message || 'មិនអាចផ្ញើ OTP បានទេ សូមព្យាយាមម្តងទៀត';
    fieldErrors.value.email = message;
    if (err.response?.data?.retry_after) {
      resendCooldown.value = err.response.data.retry_after;
      startResendCooldown();
    }
  } finally {
    sending.value = false;
  }
};

// Step 2: OTP Handling
const startCountdown = () => {
  timeLeft.value = 300;
  countdownTimer = setInterval(() => {
    timeLeft.value--;
    if (timeLeft.value <= 0) {
      clearInterval(countdownTimer);
      showToast('លេខកូដ OTP បានផុតកំណត់សុពលភាព សូមស្នើម្តងទៀត', 'error');
      currentStep.value = 0;
    }
  }, 1000);
};

const startResendCooldown = () => {
  resendCooldown.value = 60;
  resendTimer = setInterval(() => {
    resendCooldown.value--;
    if (resendCooldown.value <= 0) {
      clearInterval(resendTimer);
    }
  }, 1000);
};

const handleOtpInput = (index, event) => {
  const val = event.target.value.replace(/[^0-9]/g, '');
  event.target.value = val ? val[0] : '';
  otpDigits.value[index] = val ? val[0] : '';

  if (val && index < 5) {
    nextTick(() => { otpInputs.value[index + 1]?.focus(); });
  }
};

const handleOtpKeydown = (index, event) => {
  if (event.key === 'Backspace' && !otpDigits.value[index] && index > 0) {
    nextTick(() => { otpInputs.value[index - 1]?.focus(); });
  }
};

const handleOtpPaste = (event) => {
  event.preventDefault();
  const pasteData = (event.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
  if (pasteData) {
    const digits = pasteData.slice(0, 6).split('');
    digits.forEach((d, i) => {
      if (otpInputs.value[i]) {
        otpInputs.value[i].value = d;
        otpDigits.value[i] = d;
      }
    });
    const nextIdx = Math.min(digits.length, 5);
    nextTick(() => { otpInputs.value[nextIdx]?.focus(); });
  }
};

const handleOtpFocus = (index) => {
  // Select all text on focus for easier replacement
  nextTick(() => { otpInputs.value[index]?.select(); });
};

const handleVerifyOtp = async () => {
  if (otpFilled.value < 6) return;

  verifying.value = true;
  const otp = otpDigits.value.join('');

  try {
    const res = await axios.post('/api/forgot-password/verify-otp', {
      email: form.value.email.toLowerCase().trim(),
      otp
    });

    if (res.data.success) {
      showToast(res.data.message || 'ការផ្ទៀងផ្ទាត់ OTP ជោគជ័យ!');
      form.value.resetToken = res.data.reset_token;
      currentStep.value = 2;
      clearInterval(countdownTimer);
      clearInterval(resendTimer);
    } else {
      showToast(res.data.message || 'លេខកូដ OTP មិនត្រឹមត្រូវ', 'error');
      if (res.data.remaining_attempts !== undefined && res.data.remaining_attempts <= 0) {
        currentStep.value = 0;
        clearInterval(countdownTimer);
        clearInterval(resendTimer);
      }
    }
  } catch (err) {
    const message = err.response?.data?.message || 'ការផ្ទៀងផ្ទាត់ OTP បរាជ័យ';
    showToast(message, 'error');
    if (err.response?.data?.remaining_attempts !== undefined && err.response.data.remaining_attempts <= 0) {
      currentStep.value = 0;
      clearInterval(countdownTimer);
      clearInterval(resendTimer);
    }
  } finally {
    verifying.value = false;
  }
};

const handleResendOtp = async () => {
  if (resendCooldown.value > 0 || resending.value) return;

  resending.value = true;
  try {
    const res = await axios.post('/api/forgot-password/send-otp', {
      email: form.value.email.toLowerCase().trim()
    });

    if (res.data.success) {
      showToast(res.data.message || 'លេខកូដ OTP ថ្មីត្រូវបានផ្ញើរួចរាល់!');
      otpDigits.value = ['', '', '', '', '', ''];
      timeLeft.value = 300;
      startResendCooldown();
    } else {
      showToast(res.data.message || 'មិនអាចផ្ញើម្តងទៀតបាន', 'error');
      if (res.data.retry_after) {
        resendCooldown.value = res.data.retry_after;
        startResendCooldown();
      }
    }
  } catch (err) {
    showToast(err.response?.data?.message || 'មិនអាចផ្ញើម្តងទៀតបាន', 'error');
    if (err.response?.data?.retry_after) {
      resendCooldown.value = err.response.data.retry_after;
      startResendCooldown();
    }
  } finally {
    resending.value = false;
  }
};

const goBackToEmail = () => {
  currentStep.value = 0;
  clearInterval(countdownTimer);
  clearInterval(resendTimer);
  otpDigits.value = ['', '', '', '', '', ''];
};

// Step 3: Reset Password
const handleResetPassword = async () => {
  if (!canSubmit.value) return;

  resetting.value = true;
  try {
    const res = await axios.post('/api/forgot-password/reset', {
      email: form.value.email.toLowerCase().trim(),
      token: form.value.resetToken,
      password: form.value.newPassword,
      password_confirmation: form.value.confirmPassword
    });

    if (res.data.success) {
      showToast('🎉 ពាក្យសម្ងាត់ត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ! កំពុងបញ្ចូលទៅកាន់ទំព័រចូលប្រើ...');
      setTimeout(() => {
        window.location.href = '/portal';
      }, 2000);
    } else {
      showToast(res.data.message || 'ការកំណត់ពាក្យសម្ងាត់បរាជ័យ', 'error');
    }
  } catch (err) {
    showToast(err.response?.data?.message || 'ការកំណត់ពាក្យសម្ងាត់បរាជ័យ', 'error');
  } finally {
    resetting.value = false;
  }
};

const formatTime = (seconds) => {
  const mins = Math.floor(seconds / 60);
  const secs = seconds % 60;
  return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
};

// Lifecycle
onMounted(() => {
  // Load system settings
  axios.get('/api/settings').then(res => {
    if (res.data) {
      schoolName.value = res.data.school_name || schoolName.value;
      schoolNameEn.value = res.data.school_name_en || schoolNameEn.value;
      if (res.data.school_logo) {
        logoUrl.value = res.data.school_logo.startsWith('http') ? res.data.school_logo : `/storage/${res.data.school_logo.replace(/^\//, '')}`;
      }
    }
  }).catch(() => {});
});

onUnmounted(() => {
  if (countdownTimer) clearInterval(countdownTimer);
  if (resendTimer) clearInterval(resendTimer);
});
</script>

<style scoped>
/* OTP Input Box Animations */
.otp-box {
  transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
}
.otp-box:focus {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 113, 227, 0.15);
}

/* Pulse animation for completed OTP */
@keyframes pulse-once {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}
.animate-pulse-once {
  animation: pulse-once 0.3s ease-out;
}

/* Fade transition for toast */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

/* Fade up animation */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(18px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-up { opacity: 0; animation: fadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
.animation-delay-100 { animation-delay: 100ms; }
.animation-delay-200 { animation-delay: 200ms; }
.animation-delay-300 { animation-delay: 300ms; }
.animation-delay-400 { animation-delay: 400ms; }

/* Blob animation */
@keyframes blob {
  0%, 100% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(24px, -32px) scale(1.08); }
  66% { transform: translate(-20px, 20px) scale(0.94); }
}
.animate-blob { animation: blob 8s ease-in-out infinite; }
.animation-delay-2000 { animation-delay: 2s; }
.animation-delay-4000 { animation-delay: 4s; }

/* Shimmer animation */
@keyframes shimmer {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(200%); }
}
.animate-shimmer { animation: shimmer 3s cubic-bezier(0.4, 0, 0.2, 1) infinite; }

/* Custom autofill styles for light mode */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
  -webkit-text-fill-color: #1e293b !important;
  -webkit-box-shadow: 0 0 0px 1000px #ffffff inset !important;
  box-shadow: 0 0 0px 1000px #ffffff inset !important;
  transition: background-color 5000s ease-in-out 0s;
  caret-color: #1e293b;
}

/* Dark mode autofill */
.dark input:-webkit-autofill,
.dark input:-webkit-autofill:hover,
.dark input:-webkit-autofill:focus,
.dark input:-webkit-autofill:active {
  -webkit-text-fill-color: #f1f5f9 !important;
  -webkit-box-shadow: 0 0 0px 1000px #16181D inset !important;
  box-shadow: 0 0 0px 1000px #16181D inset !important;
  transition: background-color 5000s ease-in-out 0s;
  caret-color: #f1f5f9;
}

/* Focus visible for accessibility */
*:focus-visible {
  outline: 2px solid #0071e3;
  outline-offset: 2px;
}

/* Smooth scroll */
html { scroll-behavior: smooth; }
</style>