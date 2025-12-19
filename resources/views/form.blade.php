{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head> --}}
<x-app-layout>
   <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-6 text-center">
            Select Location
        </h2>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Province
            </label>
            <input
                list="provinceList"
                id="province"
                placeholder="Type or select province"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >
            <datalist id="provinceList"></datalist>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                City / Regency
            </label>
            <input
                list="cityList"
                id="city"
                placeholder="Type or select city"
                disabled
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       bg-gray-100 cursor-not-allowed
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >
            <datalist id="cityList"></datalist>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                District
            </label>
            <input
                list="districtList"
                id="district"
                placeholder="Type or select district"
                disabled
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       bg-gray-100 cursor-not-allowed
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >
            <datalist id="districtList"></datalist>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Subdistrict
            </label>
            <input
                list="subdistrictList"
                id="subdistrict"
                placeholder="Type or select subdistrict"
                disabled
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       bg-gray-100 cursor-not-allowed
                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >
            <datalist id="subdistrictList"></datalist>
        </div>
    </div>
</div>

<script>
    async function fetchData(url, listId, inputId) {
        const res = await fetch(url);
        const data = await res.json();

        const list = document.getElementById(listId);
        const input = document.getElementById(inputId);

        list.innerHTML = '';
        input.value = '';
        input.disabled = false;

        data.forEach(item => {
            list.innerHTML += `<option data-id="${item.id}" value="${item.name}"></option>`;
        });
    }


    fetchData('/provinces', 'provinceList', 'province');


    province.addEventListener('change', function () {
        const option = [...provinceList.options].find(o => o.value === this.value);
        if (option) fetchData(`/cities/${option.dataset.id}`, 'cityList', 'city');
    });


    city.addEventListener('change', function () {
        const option = [...cityList.options].find(o => o.value === this.value);
        if (option) fetchData(`/districts/${option.dataset.id}`, 'districtList', 'district');
    });


    district.addEventListener('change', function () {
        const option = [...districtList.options].find(o => o.value === this.value);
        if (option) fetchData(`/subdistricts/${option.dataset.id}`, 'subdistrictList', 'subdistrict');
    });
</script>

</x-app-layout>
