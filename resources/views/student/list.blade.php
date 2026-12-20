<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-sm font-medium text-blue-600">Student directory</p><h1 class="mt-1 text-3xl font-bold tracking-tight text-gray-900">Students</h1><p class="mt-2 text-gray-600">Keep your learner records organized and up to date.</p></div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Create Student</a>
    </div>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
        class="mt-6 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 sm:max-w-md"
    >

    <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm"><table class="w-full min-w-[650px] text-left text-sm">
        <thead>
            <tr>
                <th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">ID</th>
                <th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Name</th>
                <th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Email</th>
                <th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Phone</th>
                <th class="bg-gray-50 px-4 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            <tr>
                <td colspan="5" class="px-4 py-10 text-center text-gray-500">No students found.</td>
            </tr>
        </tbody>
    </table></div>

    <div id="student-pagination" class="mt-5 flex items-center justify-center gap-4 text-sm text-gray-600">
        <button type="button" id="student-previous" disabled class="rounded-md border border-gray-300 px-3 py-2 font-medium hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" disabled class="rounded-md border border-gray-300 px-3 py-2 font-medium hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ search, page });

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`/students/data?${params}`, {
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
                console.error(error);
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-10 text-center text-gray-500">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr class="border-t border-gray-100 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(student.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a class="mr-3 font-medium text-blue-600 hover:text-blue-700" href="/students/${student.id}">View</a>
                        <a class="font-medium text-gray-600 hover:text-gray-900" href="/students/${student.id}/edit">Edit</a>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;
            pageLabel.textContent = `Page ${currentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
