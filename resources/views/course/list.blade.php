<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Courses</h1>
            <p class="mt-1 text-gray-500">Browse, search and manage your courses.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Create Course</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <div class="mb-4 md:max-w-sm">
            <label for="course-search" class="block text-sm font-medium text-gray-700">Search Courses</label>

            <input
                type="search"
                id="course-search"
                class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                placeholder="Search by course name..."
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] whitespace-nowrap text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3 [&_th]:font-semibold">
                <thead class="border-b border-gray-200 bg-gray-100">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 [&_tr:hover]:bg-gray-50" id="course-results">
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->duration }} weeks</td>
                            <td>{{ number_format($course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="{{ route('courses.show', $course) }}" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let searchController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function searchCourses(search) {
            // Cancel the previous request that may still be running.
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr><td colspan="7">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                // A cancelled request is expected, not an error.
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML =
                    '<tr><td colspan="7">Something went wrong while searching. Please try again.</td></tr>';
            }
        }

        // Wait until the user stops typing before sending a request.
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">View</a>
                        <a href="/courses/${course.id}/edit" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>