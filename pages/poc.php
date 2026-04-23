<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Philippine Address Dropdown</title>
  <style>
    select {
      margin: 5px;
      padding: 5px;
      width: 320px;
    }
  </style>
</head>
<body>

<h2>Select Philippine Address</h2>

<select id="region">
  <option value="">-- Select Region --</option>
</select>

<select id="province" disabled>
  <option value="">-- Select Province --</option>
</select>

<select id="city" disabled>
  <option value="">-- Select City/Municipality --</option>
</select>

<select id="barangay" disabled>
  <option value="">-- Select Barangay --</option>
</select>

<script>
  let flatData = [];
  let nestedData = {};
  const regionMap = {};
  const provinceMap = {};
  const cityMap = {};

  async function loadAllData() {
    try {
      const [barangayRes, regionRes, provinceRes, cityRes] = await Promise.all([
        fetch('barangay.json'),
        fetch('region.json'),
        fetch('province.json'),
        fetch('city.json')
      ]);

      if (!barangayRes.ok || !regionRes.ok || !provinceRes.ok || !cityRes.ok) {
        throw new Error("One or more files failed to load.");
      }

      flatData = await barangayRes.json();
      const regions = await regionRes.json();
      const provinces = await provinceRes.json();
      const cities = await cityRes.json();

      // Build lookup maps
      regions.forEach(r => regionMap[r.region_code] = r.region_name);
      provinces.forEach(p => provinceMap[p.province_code] = p.province_name);
      cities.forEach(c => cityMap[c.city_code] = c.city_name);

      // Convert flatData to nested structure
      nestedData = flatData.reduce((acc, item) => {
        const { region_code, province_code, city_code, brgy_name } = item;
        if (!acc[region_code]) acc[region_code] = {};
        if (!acc[region_code][province_code]) acc[region_code][province_code] = {};
        if (!acc[region_code][province_code][city_code]) acc[region_code][province_code][city_code] = [];
        acc[region_code][province_code][city_code].push(brgy_name);
        return acc;
      }, {});

      populateRegions();
    } catch (err) {
      console.error('Error loading data:', err);
      alert('Failed to load address data.');
    }
  }

  function populateRegions() {
    const regionSelect = document.getElementById('region');
    regionSelect.innerHTML = '<option value="">-- Select Region --</option>';
    Object.keys(nestedData).forEach(regionCode => {
      const option = document.createElement('option');
      option.value = regionCode;
      option.textContent = regionMap[regionCode] || `Region ${regionCode}`;
      regionSelect.appendChild(option);
    });
    document.getElementById('province').disabled = true;
    document.getElementById('city').disabled = true;
    document.getElementById('barangay').disabled = true;
  }

  document.getElementById('region').addEventListener('change', function () {
    const regionCode = this.value;
    const provinceSelect = document.getElementById('province');
    const citySelect = document.getElementById('city');
    const barangaySelect = document.getElementById('barangay');

    provinceSelect.innerHTML = '<option value="">-- Select Province --</option>';
    citySelect.innerHTML = '<option value="">-- Select City/Municipality --</option>';
    barangaySelect.innerHTML = '<option value="">-- Select Barangay --</option>';

    if (!nestedData[regionCode]) {
      provinceSelect.disabled = true;
      citySelect.disabled = true;
      barangaySelect.disabled = true;
      return;
    }

    Object.keys(nestedData[regionCode]).forEach(provinceCode => {
      const option = document.createElement('option');
      option.value = provinceCode;
      option.textContent = provinceMap[provinceCode] || `Province ${provinceCode}`;
      provinceSelect.appendChild(option);
    });

    provinceSelect.disabled = false;
    citySelect.disabled = true;
    barangaySelect.disabled = true;
  });

  document.getElementById('province').addEventListener('change', function () {
    const regionCode = document.getElementById('region').value;
    const provinceCode = this.value;
    const citySelect = document.getElementById('city');
    const barangaySelect = document.getElementById('barangay');

    citySelect.innerHTML = '<option value="">-- Select City/Municipality --</option>';
    barangaySelect.innerHTML = '<option value="">-- Select Barangay --</option>';

    if (!nestedData[regionCode][provinceCode]) {
      citySelect.disabled = true;
      barangaySelect.disabled = true;
      return;
    }

    Object.keys(nestedData[regionCode][provinceCode]).forEach(cityCode => {
      const option = document.createElement('option');
      option.value = cityCode;
      option.textContent = cityMap[cityCode] || `City ${cityCode}`;
      citySelect.appendChild(option);
    });

    citySelect.disabled = false;
    barangaySelect.disabled = true;
  });

  document.getElementById('city').addEventListener('change', function () {
    const regionCode = document.getElementById('region').value;
    const provinceCode = document.getElementById('province').value;
    const cityCode = this.value;
    const barangaySelect = document.getElementById('barangay');

    barangaySelect.innerHTML = '<option value="">-- Select Barangay --</option>';

    if (!nestedData[regionCode][provinceCode][cityCode]) {
      barangaySelect.disabled = true;
      return;
    }

    nestedData[regionCode][provinceCode][cityCode].forEach(brgyName => {
      const option = document.createElement('option');
      option.value = brgyName;
      option.textContent = brgyName;
      barangaySelect.appendChild(option);
    });

    barangaySelect.disabled = false;
  });

  loadAllData();
</script>

</body>
</html>
  