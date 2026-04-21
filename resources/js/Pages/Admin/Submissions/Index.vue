<template>
  <AdminLayout>
    <template #breadcrumb>
      <span class="font-semibold text-slate-900 text-sm tracking-wide">Submissions</span>
    </template>

    <Head title="Form Submissions" />

    <div class="flex flex-col gap-6 pb-10">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 mb-2">
            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
            <span class="text-xs font-bold uppercase tracking-widest text-indigo-500">Form Data</span>
          </div>
          <div class="flex items-center gap-3">
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight leading-tight">Submissions</h1>
            <!-- Unread badge -->
            <span
              v-if="unreadCount > 0"
              class="inline-flex items-center justify-center min-w-[1.5rem] h-6 px-2 rounded-full bg-rose-500 text-white text-[11px] font-bold"
            >
              {{ unreadCount }}
            </span>
          </div>
          <p class="mt-1 text-sm text-slate-500">Review submitted form data and field values from the admin panel.</p>
        </div>
        <div class="flex items-center gap-2">
          <!-- Mark all read -->
          <button
            v-if="unreadCount > 0"
            @click="markAllRead"
            :disabled="markingAll"
            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 disabled:opacity-60"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Mark all read
          </button>
          <button
            @click="exportCsv"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
            </svg>
            Export CSV
          </button>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-4">
          <div class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Total</div>
          <div class="mt-1 text-2xl font-bold text-slate-900">{{ submissions.total || 0 }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4">
          <div class="text-[11px] font-bold uppercase tracking-widest text-indigo-500">Registered</div>
          <div class="mt-1 text-2xl font-bold text-slate-900">{{ registeredCount }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4">
          <div class="text-[11px] font-bold uppercase tracking-widest text-amber-500">Guests</div>
          <div class="mt-1 text-2xl font-bold text-slate-900">{{ guestCount }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4">
          <div class="text-[11px] font-bold uppercase tracking-widest text-emerald-500">Today</div>
          <div class="mt-1 text-2xl font-bold text-slate-900">{{ todayCount }}</div>
        </div>
        <!-- Unread stat card -->
        <div
          class="rounded-2xl p-4 border"
          :class="unreadCount > 0 ? 'bg-rose-50 border-rose-200' : 'bg-white border-slate-200'"
        >
          <div
            class="text-[11px] font-bold uppercase tracking-widest"
            :class="unreadCount > 0 ? 'text-rose-500' : 'text-slate-500'"
          >Unread</div>
          <div
            class="mt-1 text-2xl font-bold"
            :class="unreadCount > 0 ? 'text-rose-600' : 'text-slate-900'"
          >{{ unreadCount }}</div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white border border-slate-200 rounded-2xl shadow-sm px-6 py-5">
        <div class="grid gap-4 md:grid-cols-[1fr_180px_180px_auto] items-end">
          <div class="flex flex-col gap-1.5">
            <label class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Search</label>
            <div class="relative">
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <input
                v-model="search"
                @keyup.enter="fetchSubmissions"
                type="search"
                class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                placeholder="Search by ID, form name, or email…"
              />
            </div>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[11px] font-bold uppercase tracking-widest text-slate-500">User Type</label>
            <select
              v-model="userType"
              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
              <option value="">All</option>
              <option value="registered">Registered</option>
              <option value="guest">Guests</option>
            </select>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Service</label>
            <select
              v-model="serviceId"
              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
              <option value="">All</option>
              <option
                v-for="service in props.services"
                :key="service.id"
                :value="String(service.id)"
              >
                {{ service.name }}
              </option>
            </select>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Read Status</label>
            <select
              v-model="readStatus"
              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
              <option value="">All</option>
              <option value="unread">Unread</option>
              <option value="read">Read</option>
            </select>
          </div>
          <div class="flex gap-2">
            <button
              @click="fetchSubmissions"
              class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800"
            >
              Apply
            </button>
            <button
              v-if="search || userType || readStatus || serviceId"
              @click="resetFilters"
              class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50"
            >
              Reset
            </button>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-3.5 border-b border-slate-100 flex items-center justify-between">
          <p class="text-xs text-slate-500">
            Showing
            <span class="font-semibold text-slate-800">{{ filteredSubmissions.length }}</span>
            of
            <span class="font-semibold text-slate-800">{{ submissions.total || 0 }}</span>
            submissions
          </p>
          <div class="flex items-center gap-2">
            <button
              @click="expandAll"
              class="text-xs font-semibold text-indigo-600 hover:text-indigo-700"
            >
              {{ allExpanded ? 'Collapse all' : 'Expand all' }}
            </button>
          </div>
        </div>

        <!-- Empty state -->
        <div v-if="filteredSubmissions.length === 0" class="px-6 py-16 text-center">
          <div class="mx-auto w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
            <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 014-4h3m0 0l-3-3m3 3l-3 3M5 3h10a2 2 0 012 2v3" />
            </svg>
          </div>
          <h3 class="text-sm font-semibold text-slate-900">No submissions found</h3>
          <p class="mt-1 text-xs text-slate-500">Try adjusting your filters or search term.</p>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-100 text-left text-sm text-slate-700">
            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-widest text-slate-500">
              <tr>
                <th class="px-5 py-3 w-10"></th>
                <th class="px-5 py-3 whitespace-nowrap">Status</th>
                <th class="px-5 py-3 whitespace-nowrap">ID</th>
                <th class="px-5 py-3 whitespace-nowrap">Form</th>
                <th class="px-5 py-3 whitespace-nowrap">Service</th>
                <th class="px-5 py-3 whitespace-nowrap">Submitted By</th>
                <th class="px-5 py-3 whitespace-nowrap">Fields</th>
                <th class="px-5 py-3 whitespace-nowrap">Date</th>
                <th class="px-5 py-3 whitespace-nowrap text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <template v-for="submission in filteredSubmissions" :key="submission.id">
                <!-- Row bg highlights unread -->
                <tr
                  class="transition-colors"
                  :class="!submission.is_read ? 'bg-rose-50/40 hover:bg-rose-50/70' : 'hover:bg-slate-50/60'"
                >
                  <td class="px-5 py-4">
                    <button
                      @click="toggleRow(submission.id)"
                      class="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-100 transition"
                    >
                      <svg
                        class="w-4 h-4 text-slate-500 transition-transform"
                        :class="{ 'rotate-90': expanded[submission.id] }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                    </button>
                  </td>

                  <!-- Read / Unread badge -->
                  <td class="px-5 py-4 whitespace-nowrap">
                    <span
                      v-if="!submission.is_read"
                      class="inline-flex items-center gap-1 rounded-full bg-rose-100 border border-rose-200 px-2.5 py-1 text-[11px] font-bold text-rose-600"
                    >
                      <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                      Unread
                    </span>
                    <span
                      v-else
                      class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500"
                    >
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                      </svg>
                      Read
                    </span>
                  </td>

                  <td class="px-5 py-4 whitespace-nowrap">
                    <span
                      class="inline-flex items-center rounded-lg px-2 py-1 text-xs font-semibold"
                      :class="!submission.is_read ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700'"
                    >
                      #{{ submission.id }}
                    </span>
                  </td>
                  <td class="px-5 py-4 whitespace-nowrap">
                    <div v-if="submission.form && submission.form.name" class="flex items-center gap-2">
                      <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold">
                        {{ submission.form.name.charAt(0).toUpperCase() }}
                      </div>
                      <div>
                        <div class="text-sm font-medium text-slate-900">{{ submission.form.name }}</div>
                        <div class="text-xs text-slate-500">{{ submission.form.slug }}</div>
                      </div>
                    </div>
                    <span v-else class="text-sm text-slate-400">—</span>
                  </td>
                  <td class="px-5 py-4 whitespace-nowrap">
                    <div v-if="submission.form && submission.form.service && submission.form.service.name" class="text-sm font-medium text-slate-900">
                      {{ submission.form.service.name }}
                    </div>
                    <div v-if="submission.form && submission.form.service && submission.form.service.slug" class="text-xs text-slate-500">
                      {{ submission.form.service.slug }}
                    </div>
                    <span v-else class="text-sm text-slate-400">—</span>
                  </td>
                  <td class="px-5 py-4 whitespace-nowrap">
                    <div v-if="submission.user" class="flex items-center gap-2">
                      <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-white flex items-center justify-center text-xs font-bold">
                        {{ submission.user.name.charAt(0).toUpperCase() }}
                      </div>
                      <div>
                        <div class="text-sm font-medium text-slate-900">{{ submission.user.name }}</div>
                        <div class="text-xs text-slate-500">{{ submission.user.email }}</div>
                      </div>
                    </div>
                    <div v-else class="flex items-center gap-2">
                      <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                      </div>
                      <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 border border-amber-200">
                        Guest
                      </span>
                    </div>
                  </td>
                  <td class="px-5 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                      </svg>
                      {{ submission.values?.length || 0 }} fields
                    </span>
                  </td>
                  <td class="px-5 py-4 whitespace-nowrap">
                    <div class="text-sm text-slate-700">{{ formatDate(submission.created_at) }}</div>
                    <div class="text-xs text-slate-500">{{ timeAgo(submission.created_at) }}</div>
                  </td>
                  <td class="px-5 py-4 whitespace-nowrap text-right">
                    <div class="flex items-center justify-end gap-2">
                      <!-- Mark as read (only shown for unread) -->
                      <button
                        v-if="!submission.is_read"
                        @click="markRead(submission)"
                        :disabled="marking[submission.id]"
                        title="Mark as read"
                        class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 disabled:opacity-50"
                      >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        Read
                      </button>
                      <button
                        @click="openDetail(submission)"
                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                      >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        View
                      </button>
                    </div>
                  </td>
                </tr>

                <!-- Expanded row -->
                <tr v-if="expanded[submission.id]" class="bg-slate-50/60">
                  <td colspan="9" class="px-5 py-5">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                      <div
                        v-for="value in submission.values"
                        :key="value.id"
                        class="rounded-xl border border-slate-200 bg-white p-3.5"
                      >
                        <div class="flex items-center justify-between mb-2">
                          <div class="flex items-center gap-1.5">
                            <FieldIcon :type="value.field?.type" />
                            <span class="text-[11px] uppercase tracking-wide font-semibold text-slate-500">
                              {{ value.field?.label || 'Field' }}
                            </span>
                          </div>
                          <span class="text-[10px] font-medium text-slate-400 uppercase">{{ value.field?.type }}</span>
                        </div>
                        <FieldValue :value="value.value" :type="value.field?.type" />
                      </div>
                    </div>
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div
          v-if="submissions.last_page > 1"
          class="flex flex-col gap-3 px-6 py-4 border-t border-slate-100 sm:flex-row sm:items-center sm:justify-between"
        >
          <div class="text-sm text-slate-500">
            Page <span class="font-semibold text-slate-800">{{ submissions.current_page }}</span>
            of <span class="font-semibold text-slate-800">{{ submissions.last_page }}</span>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <button
              :disabled="!submissions.prev_page_url"
              @click="navigate(submissions.current_page - 1)"
              class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed"
            >
              ← Previous
            </button>
            <button
              :disabled="!submissions.next_page_url"
              @click="navigate(submissions.current_page + 1)"
              class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed"
            >
              Next →
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Detail Drawer -->
    <Transition
      enter-active-class="transition duration-200"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-150"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="detailSubmission"
        class="fixed inset-0 bg-slate-900/50 z-40"
        @click="detailSubmission = null"
      ></div>
    </Transition>
    <Transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="translate-x-full"
      enter-to-class="translate-x-0"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="translate-x-0"
      leave-to-class="translate-x-full"
    >
      <div
        v-if="detailSubmission"
        class="fixed top-0 right-0 h-full w-full sm:max-w-xl bg-white shadow-2xl z-50 overflow-y-auto"
      >
        <div class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 flex items-center justify-between z-10">
          <div>
            <div class="flex items-center gap-2 mb-0.5">
              <span class="text-[11px] font-bold uppercase tracking-widest text-indigo-500">
                Submission #{{ detailSubmission.id }}
              </span>
              <span
                v-if="!detailSubmission.is_read"
                class="inline-flex items-center gap-1 rounded-full bg-rose-100 border border-rose-200 px-2 py-0.5 text-[10px] font-bold text-rose-600"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                Unread
              </span>
            </div>
            <h3 class="text-lg font-bold text-slate-900">{{ (detailSubmission.form && detailSubmission.form.name) ? detailSubmission.form.name : 'Form' }}</h3>
            <p v-if="detailSubmission.form && detailSubmission.form.service && detailSubmission.form.service.name" class="text-sm text-slate-500">Service: {{ detailSubmission.form.service.name }}</p>
          </div>
          <button
            @click="detailSubmission = null"
            class="w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center hover:bg-slate-50"
          >
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <div class="p-6 space-y-5">
          <!-- Meta -->
          <div class="grid grid-cols-2 gap-3">
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
              <div class="text-[10px] uppercase font-bold tracking-widest text-slate-500">Submitted By</div>
              <div class="mt-1 text-sm font-semibold text-slate-900">
                {{ detailSubmission.user?.name || 'Guest' }}
              </div>
              <div v-if="detailSubmission.user?.email" class="text-xs text-slate-500">
                {{ detailSubmission.user.email }}
              </div>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
              <div class="text-[10px] uppercase font-bold tracking-widest text-slate-500">Date</div>
              <div class="mt-1 text-sm font-semibold text-slate-900">{{ formatDate(detailSubmission.created_at) }}</div>
              <div class="text-xs text-slate-500">{{ timeAgo(detailSubmission.created_at) }}</div>
            </div>
          </div>

          <!-- Values -->
          <div class="space-y-3">
            <div class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Field Values</div>
            <div
              v-for="value in detailSubmission.values"
              :key="value.id"
              class="rounded-xl border border-slate-200 bg-white p-4"
            >
              <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-2">
                  <FieldIcon :type="value.field?.type" />
                  <span class="text-sm font-semibold text-slate-800">
                    {{ value.field?.label || 'Field' }}
                  </span>
                  <span v-if="value.field?.is_required" class="text-xs text-rose-500">*</span>
                </div>
                <span class="text-[10px] font-medium text-slate-400 uppercase bg-slate-100 px-1.5 py-0.5 rounded">
                  {{ value.field?.type }}
                </span>
              </div>
              <FieldValue :value="value.value" :type="value.field?.type" :expanded="true" />
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, h } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  submissions:  Object,
  filters:      Object,
  services:     Array,
  unread_count: Number,
});

const search      = ref(props.filters?.search       || '');
const serviceId   = ref(props.filters?.service_id   || '');
const userType    = ref(props.filters?.userType     || '');
const readStatus  = ref(props.filters?.read_status  || '');
const expanded    = ref({});
const detailSubmission = ref(null);

// Per-row marking state  
const marking     = ref({});
const markingAll  = ref(false);

// Live unread count tracked locally so the UI updates without a full reload
const unreadCount = ref(props.unread_count ?? 0);

// Filtered list (client-side user type filter on top of server data)
const filteredSubmissions = computed(() => {
  let list = props.submissions.data || [];
  if (userType.value === 'registered') list = list.filter(s => s.user);
  if (userType.value === 'guest')      list = list.filter(s => !s.user);
  return list;
});

const registeredCount = computed(() => props.submissions.data?.filter(s => s.user).length  || 0);
const guestCount      = computed(() => props.submissions.data?.filter(s => !s.user).length || 0);
const todayCount      = computed(() => {
  const today = new Date().toDateString();
  return props.submissions.data?.filter(s => new Date(s.created_at).toDateString() === today).length || 0;
});

const allExpanded = computed(() => {
  const ids = filteredSubmissions.value.map(s => s.id);
  return ids.length > 0 && ids.every(id => expanded.value[id]);
});

function toggleRow(id) {
  expanded.value[id] = !expanded.value[id];
}

function expandAll() {
  if (allExpanded.value) {
    expanded.value = {};
  } else {
    filteredSubmissions.value.forEach(s => { expanded.value[s.id] = true; });
  }
}

function openDetail(submission) {
  detailSubmission.value = submission;
  // Auto-mark as read when the detail drawer is opened
  if (!submission.is_read) {
    markRead(submission);
  }
}

/** Mark a single submission as read (optimistic update). */
function markRead(submission) {
  if (submission.is_read || marking.value[submission.id]) return;
  marking.value[submission.id] = true;

  // Optimistic update
  submission.is_read = true;
  unreadCount.value  = Math.max(0, unreadCount.value - 1);

  router.patch(
    route('admin.submissions.mark-read', submission.id),
    {},
    {
      preserveState: true,
      preserveScroll: true,
      onFinish: () => { marking.value[submission.id] = false; },
      onError: () => {
        // Rollback on failure
        submission.is_read = false;
        unreadCount.value++;
        marking.value[submission.id] = false;
      },
    }
  );
}

/** Mark ALL unread submissions as read. */
function markAllRead() {
  if (markingAll.value) return;
  markingAll.value = true;

  // Optimistic update
  (props.submissions.data || []).forEach(s => { s.is_read = true; });
  unreadCount.value = 0;

  router.patch(
    route('admin.submissions.mark-all-read'),
    {},
    {
      preserveState: true,
      preserveScroll: true,
      onFinish: () => { markingAll.value = false; },
      onError: () => {
        markingAll.value = false;
        // Reload to get correct server state
        router.reload({ only: ['submissions', 'unread_count'] });
      },
    }
  );
}

function fetchSubmissions() {
  router.get(
    route('admin.submissions.index'),
    { search: search.value, service_id: serviceId.value, read_status: readStatus.value },
    { preserveState: true, replace: true }
  );
}

function navigate(page) {
  router.get(
    route('admin.submissions.index'),
    { search: search.value, service_id: serviceId.value, read_status: readStatus.value, page },
    { preserveState: true, replace: true }
  );
}

function resetFilters() {
  search.value     = '';
  serviceId.value  = '';
  userType.value   = '';
  readStatus.value = '';
  fetchSubmissions();
}

function formatDate(str) {
  if (!str) return '—';
  return new Date(str).toLocaleString(undefined, {
    year: 'numeric', month: 'short', day: 'numeric',
    hour: '2-digit', minute: '2-digit',
  });
}

function timeAgo(str) {
  if (!str) return '';
  const diff = (Date.now() - new Date(str).getTime()) / 1000;
  if (diff < 60)      return 'just now';
  if (diff < 3600)    return `${Math.floor(diff / 60)}m ago`;
  if (diff < 86400)   return `${Math.floor(diff / 3600)}h ago`;
  if (diff < 2592000) return `${Math.floor(diff / 86400)}d ago`;
  return `${Math.floor(diff / 2592000)}mo ago`;
}

function exportCsv() {
  const rows = [['ID', 'Form', 'Service', 'User', 'Email', 'Field', 'Value', 'Date', 'Is Read']];
  filteredSubmissions.value.forEach(s => {
    (s.values || []).forEach(v => {
      rows.push([
        s.id,
        s.form?.name         || '',
        s.form?.service?.name || '',
        s.user?.name         || 'Guest',
        s.user?.email        || '',
        v.field?.label       || '',
        v.value              || '',
        s.created_at,
        s.is_read ? 'Yes' : 'No',
      ]);
    });
  });
  const csv  = rows.map(r => r.map(c => `"${String(c).replace(/"/g, '""')}"`).join(',')).join('\n');
  const blob = new Blob([csv], { type: 'text/csv' });
  const url  = URL.createObjectURL(blob);
  const a    = document.createElement('a');
  a.href     = url;
  a.download = `submissions-${Date.now()}.csv`;
  a.click();
  URL.revokeObjectURL(url);
}

// ---- Inline components ----
const FieldIcon = {
  props: ['type'],
  setup(p) {
    const icons = {
      text:     'M4 6h16M4 12h10M4 18h16',
      email:    'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
      number:   'M7 20l4-16m2 16l4-16M6 9h14M4 15h14',
      textarea: 'M4 6h16M4 10h16M4 14h10M4 18h16',
      select:   'M19 9l-7 7-7-7',
      radio:    'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
      checkbox: 'M5 13l4 4L19 7',
      file:     'M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13',
    };
    return () => h('svg', {
      class: 'w-3.5 h-3.5 text-indigo-500',
      fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24',
    }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: icons[p.type] || icons.text })]);
  },
};

const FieldValue = {
  props: ['value', 'type', 'expanded'],
  setup(p) {
    return () => {
      if (!p.value) {
        return h('span', { class: 'text-sm italic text-slate-400' }, 'No value provided');
      }

      if (p.type === 'file') {
        const fileName = String(p.value).split('/').pop();
        const isImage  = /\.(jpe?g|png|gif|webp|svg)$/i.test(fileName);
        const url      = p.value.startsWith('/')
          ? p.value
          : p.value.startsWith('storage/') || p.value.startsWith('uploads/')
            ? `/${p.value}`
            : `/storage/${p.value}`;

        if (isImage) {
          return h('div', { class: 'space-y-3' }, [
            h('img', { src: url, alt: fileName, class: 'w-full max-h-72 rounded-2xl border border-slate-200 object-contain' }),
            h('a', { href: url, target: '_blank', download: fileName, class: 'inline-flex items-center gap-2 rounded-lg bg-indigo-50 border border-indigo-200 px-3 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-100' }, [
              h('svg', { class: 'w-4 h-4', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
                h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3' }),
              ]),
              'Download image',
            ]),
          ]);
        }

        return h('a', { href: url, target: '_blank', download: fileName, class: 'inline-flex items-center gap-2 rounded-lg bg-indigo-50 border border-indigo-200 px-3 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-100' }, [
          h('svg', { class: 'w-4 h-4', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
            h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3' }),
          ]),
          fileName,
        ]);
      }

      if (p.type === 'checkbox') {
        try {
          const arr = JSON.parse(p.value);
          if (Array.isArray(arr)) {
            return h('div', { class: 'flex flex-wrap gap-1.5' }, arr.map(item =>
              h('span', { class: 'inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-xs font-medium text-emerald-700' }, [
                h('svg', { class: 'w-3 h-3 mr-1', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24' }, [
                  h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '3', d: 'M5 13l4 4L19 7' }),
                ]),
                item,
              ])
            ));
          }
        } catch (e) { /* fallthrough */ }
      }

      if (p.type === 'email') {
        return h('a', { href: `mailto:${p.value}`, class: 'text-sm text-indigo-600 hover:underline break-all' }, p.value);
      }

      if (p.type === 'radio' || p.type === 'select') {
        return h('span', { class: 'inline-flex items-center rounded-full bg-indigo-50 border border-indigo-200 px-2.5 py-1 text-xs font-semibold text-indigo-700' }, p.value);
      }

      if (p.type === 'number') {
        return h('span', { class: 'text-sm font-mono font-semibold text-slate-900' }, p.value);
      }

      if (p.type === 'textarea') {
        return h('p', { class: p.expanded ? 'text-sm text-slate-800 break-words whitespace-pre-wrap' : 'text-sm text-slate-800 break-words line-clamp-3' }, p.value);
      }

      return h('p', { class: 'text-sm text-slate-900 break-words' }, p.value);
    };
  },
};
</script>