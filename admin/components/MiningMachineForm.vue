<template>
  <div>
    <div v-if="loadError" class="alert alert-danger">{{ loadError }}</div>

    <div v-if="errors.length" class="alert alert-danger">
      <div v-for="(error, index) in errors" :key="index" class="error-message">* {{ error }}</div>
    </div>

    <form @submit.prevent="saveData()" id="formrest" class="forms-sample" enctype="multipart/form-data">
      <!-- ================= Machine Information ================= -->
      <div class="card card-primary card-outline mb-3">
        <div class="card-header">
          <h3 class="card-title mb-0">Machine Information</h3>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label required-label">Name</label>
            <div class="col-sm-9">
              <input type="text" v-model="form.name" class="form-control" placeholder="Machine name" />
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label required-label">Status</label>
            <div class="col-sm-9">
              <select v-model="form.status" class="form-control">
                <option :value="1">Active</option>
                <option :value="0">Inactive</option>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label required-label">Duration in hour</label>
            <div class="col-sm-9">
              <input type="number" min="1" step="1" v-model="form.duration_in_hour" class="form-control" />
              <small class="text-muted">
                Cycle duration: {{ minutes }} minutes / {{ seconds }} seconds (calculated by server)
              </small>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label required-label">Daily mining amount</label>
            <div class="col-sm-9">
              <input type="number" min="0" step="any" v-model="form.daily_mining_amount" class="form-control" />
              <small class="text-muted">
                Power per second: {{ powerPerSecondDisplay }} / Reward per cycle: {{ cycleRewardDisplay }}
              </small>
            </div>
          </div>

          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Description</label>
            <div class="col-sm-9">
              <textarea v-model="form.offer_description" class="form-control" rows="3"></textarea>
            </div>
          </div>

          <!-- Machine Image Upload -->
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Machine Image</label>
            <div class="col-sm-9">
              <input type="file" accept="image/*" @change="onImageChange" class="form-control-file" />
              <div class="mt-2" v-if="imagePreview">
                <img :src="imagePreview" alt="Machine image preview" class="img-thumbnail" style="max-height: 160px" />
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ================= Machine Specifications ================= -->
      <div class="card card-primary card-outline mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">Machine Specifications</h3>
          <button type="button" class="btn btn-sm btn-outline-primary" @click="addSpec">+ Add Specification</button>
        </div>
        <div class="card-body">
          <p v-if="!form.specifications.length" class="text-muted mb-2">No specifications added.</p>
          <div v-for="(spec, index) in form.specifications" :key="index" class="row mb-2">
            <div class="col-sm-5">
              <input type="text" v-model="spec.label" class="form-control" placeholder="Label (e.g. Hash Power)" />
            </div>
            <div class="col-sm-6">
              <input type="text" v-model="spec.value" class="form-control" placeholder="Value (e.g. 120 TH/s)" />
            </div>
            <div class="col-sm-1">
              <button type="button" class="btn btn-danger btn-sm w-100" @click="removeSpec(index)">x</button>
            </div>
          </div>
        </div>
      </div>

      <!-- ================= Rental Package Configuration ================= -->
      <div class="card card-primary card-outline mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">Rental Package Configuration</h3>
          <button type="button" class="btn btn-sm btn-outline-primary" @click="addPackage">+ Add Package</button>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead>
                <tr>
                  <th>Package Name</th>
                  <th style="width: 140px">Duration (Days)</th>
                  <th style="width: 160px">Price (Tokens)</th>
                  <th style="width: 120px">Status</th>
                  <th style="width: 70px">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(pkg, index) in form.rental_packages" :key="index">
                  <td><input type="text" v-model="pkg.package_name" class="form-control" placeholder="Package name" /></td>
                  <td><input type="number" min="1" step="1" v-model="pkg.duration_days" class="form-control" /></td>
                  <td><input type="number" min="0" step="any" v-model="pkg.price" class="form-control" /></td>
                  <td>
                    <select v-model="pkg.status" class="form-control">
                      <option :value="1">Active</option>
                      <option :value="0">Inactive</option>
                    </select>
                  </td>
                  <td>
                    <button type="button" class="btn btn-danger btn-sm w-100" @click="removePackage(index)">x</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ================= Duration Boost Configuration ================= -->
      <div class="card card-primary card-outline mb-3">
        <div class="card-header">
          <h3 class="card-title mb-0">Duration Boost Configuration</h3>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Base percentage per level (%)</label>
            <div class="col-sm-3">
              <input type="number" min="0" step="any" v-model="form.boost_configs.duration.base_percentage"
                class="form-control" @change="onBasePercentageChange('duration')" />
            </div>
            <label class="col-sm-3 col-form-label">Maximum level</label>
            <div class="col-sm-3">
              <input type="number" min="1" max="50" step="1" v-model="form.boost_configs.duration.max_level"
                class="form-control" @change="resizeLevels('duration')" />
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead>
                <tr>
                  <th style="width: 90px">Level</th>
                  <th style="width: 170px">Percentage per level (%)</th>
                  <th style="width: 170px">Upgrade Token Cost</th>
                  <th>Boosted Duration</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="row in form.boost_configs.duration.levels" :key="'dur-' + row.level">
                  <td>Level {{ row.level }}</td>
                  <td>
                    <input type="number" min="0" step="any" v-model="row.percentage" class="form-control"
                      :disabled="row.level === 1" />
                  </td>
                  <td>
                    <input type="number" min="0" step="any" v-model="row.token_cost" class="form-control"
                      :disabled="row.level === 1" />
                  </td>
                  <td>{{ formatSeconds(durationAtLevel(row)) }} ({{ durationAtLevel(row).toFixed(2) }} sec)</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ================= Power Boost Configuration ================= -->
      <div class="card card-primary card-outline mb-3">
        <div class="card-header">
          <h3 class="card-title mb-0">Power Boost Configuration</h3>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Base percentage per level (%)</label>
            <div class="col-sm-3">
              <input type="number" min="0" step="any" v-model="form.boost_configs.power.base_percentage"
                class="form-control" @change="onBasePercentageChange('power')" />
            </div>
            <label class="col-sm-3 col-form-label">Maximum level</label>
            <div class="col-sm-3">
              <input type="number" min="1" max="50" step="1" v-model="form.boost_configs.power.max_level"
                class="form-control" @change="resizeLevels('power')" />
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead>
                <tr>
                  <th style="width: 90px">Level</th>
                  <th style="width: 170px">Percentage per level (%)</th>
                  <th style="width: 170px">Upgrade Token Cost</th>
                  <th>Boosted Power per second</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="row in form.boost_configs.power.levels" :key="'pow-' + row.level">
                  <td>Level {{ row.level }}</td>
                  <td>
                    <input type="number" min="0" step="any" v-model="row.percentage" class="form-control"
                      :disabled="row.level === 1" />
                  </td>
                  <td>
                    <input type="number" min="0" step="any" v-model="row.token_cost" class="form-control"
                      :disabled="row.level === 1" />
                  </td>
                  <td>{{ powerAtLevel(row).toFixed(8) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ================= Live Calculation Preview ================= -->
      <div class="card card-info card-outline mb-3">
        <div class="card-header">
          <h3 class="card-title mb-0">Live Calculation Preview</h3>
        </div>
        <div class="card-body">
          <p class="mb-2 text-muted">
            Base duration: <strong>{{ seconds }} sec</strong> &nbsp;|&nbsp;
            Base power: <strong>{{ powerPerSecondDisplay }}</strong> / sec &nbsp;|&nbsp;
            Formula: Base × (1 + ((Level - 1) × Percentage / 100))
          </p>
          <p class="mb-3 text-muted">
            Mining Reward = Mining Power × Mining Duration in Seconds
          </p>
          <div class="table-responsive">
            <table class="table table-sm table-bordered">
              <thead>
                <tr>
                  <th>Level</th>
                  <th>Duration Boost (sec)</th>
                  <th>Duration at Power Lv 1 Reward</th>
                  <th>Power Boost (per sec)</th>
                  <th>Power at Duration Lv 1 Reward</th>
                  <th>Both at same level Reward</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="level in previewLevels" :key="'prev-' + level">
                  <td>{{ level }}</td>
                  <td>{{ durationAt(level).toFixed(2) }}</td>
                  <td>{{ rewardPreview(durationAt(level), powerAt(1)).toFixed(8) }}</td>
                  <td>{{ powerAt(level).toFixed(8) }}</td>
                  <td>{{ rewardPreview(durationAt(1), powerAt(level)).toFixed(8) }}</td>
                  <td>{{ rewardPreview(durationAt(level), powerAt(level)).toFixed(8) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-success px-5 w-100" :disabled="saving">
        <i class="bx bx-check-circle mr-1"></i> {{ saving ? "Saving..." : "Save" }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import axios from "axios";
import swal from "sweetalert2";

const props = defineProps({
  mode: { type: String, default: "add" },
  machineId: { type: [String, Number], default: null },
});

const router = useRouter();
window.Swal = swal;

const errors = ref([]);
const loadError = ref("");
const saving = ref(false);
const imageFile = ref(null);
const imagePreview = ref("");

const baseURL = useRuntimeConfig()?.public?.baseURL || "";
const apiOrigin = baseURL.replace(/\/api\/?$/, "");

const makeLevels = (maxLevel, basePercentage = 10) => {
  const count = Math.max(1, parseInt(maxLevel) || 1);
  const rows = [];
  for (let level = 1; level <= count; level++) {
    rows.push({ level, percentage: Number(basePercentage) || 0, token_cost: 0 });
  }
  return rows;
};

const makePackage = (days = "", price = "") => ({
  id: null,
  package_name: "",
  duration_days: days,
  price: price,
  status: 1,
});

const form = reactive({
  id: null,
  name: "",
  offer_description: "",
  daily_mining_amount: "",
  duration_in_hour: "",
  status: 1,
  specifications: [],
  rental_packages: [
    makePackage(30, ""),
    makePackage(60, ""),
    makePackage(90, ""),
    makePackage(120, ""),
  ],
  boost_configs: {
    duration: { base_percentage: 10, max_level: 10, levels: makeLevels(10, 10) },
    power: { base_percentage: 10, max_level: 10, levels: makeLevels(10, 10) },
  },
});

/* ------------------------ Base calculations ------------------------ */
const hours = computed(() => Number(form.duration_in_hour) || 0);
const minutes = computed(() => Math.round(hours.value * 60));
const seconds = computed(() => Math.round(hours.value * 3600));
const powerPerSecond = computed(() => (Number(form.daily_mining_amount) || 0) / 86400);
const cycleReward = computed(() => powerPerSecond.value * seconds.value);

const powerPerSecondDisplay = computed(() => powerPerSecond.value.toFixed(8));
const cycleRewardDisplay = computed(() => cycleReward.value.toFixed(8));

const formatSeconds = (sec) => {
  const s = Math.round(Number(sec) || 0);
  const h = Math.floor(s / 3600);
  const m = Math.floor((s % 3600) / 60);
  const r = s % 60;
  return `${h}h ${m}m ${r}s`;
};

/* Formula: Base × (1 + ((Level - 1) × Percentage / 100)) */
const boostValue = (base, percentage, level) => {
  const lv = Math.max(1, parseInt(level) || 1);
  const pct = Number(percentage) || 0;
  return (Number(base) || 0) * (1 + ((lv - 1) * pct) / 100);
};

const durationAtLevel = (row) => boostValue(seconds.value, row.percentage, row.level);
const powerAtLevel = (row) => boostValue(powerPerSecond.value, row.percentage, row.level);

const levelRow = (type, level) => {
  const rows = form.boost_configs[type].levels || [];
  return rows.find((r) => Number(r.level) === Number(level)) || { level, percentage: form.boost_configs[type].base_percentage };
};
const durationAt = (level) => durationAtLevel(levelRow("duration", level));
const powerAt = (level) => powerAtLevel(levelRow("power", level));
const rewardPreview = (durationSeconds, power) => (Number(durationSeconds) || 0) * (Number(power) || 0);

const previewLevels = computed(() => {
  const max = Math.max(
    Number(form.boost_configs.duration.max_level) || 1,
    Number(form.boost_configs.power.max_level) || 1
  );
  return Array.from({ length: Math.min(max, 50) }, (_, i) => i + 1);
});

/* ------------------------ Dynamic rows ------------------------ */
const onBasePercentageChange = (type) => {
  const base = Number(form.boost_configs[type].base_percentage) || 0;
  form.boost_configs[type].levels.forEach((row) => {
    if (row.level !== 1) row.percentage = base;
  });
};

const resizeLevels = (type) => {
  const cfg = form.boost_configs[type];
  let max = parseInt(cfg.max_level) || 1;
  if (max < 1) max = 1;
  if (max > 50) max = 50;
  cfg.max_level = max;

  const existing = cfg.levels || [];
  const rows = [];
  for (let level = 1; level <= max; level++) {
    const found = existing.find((r) => Number(r.level) === level);
    rows.push(
      found
        ? found
        : { level, percentage: Number(cfg.base_percentage) || 0, token_cost: 0 }
    );
  }
  cfg.levels = rows;
};

const addSpec = () => form.specifications.push({ label: "", value: "" });
const removeSpec = (index) => form.specifications.splice(index, 1);

const addPackage = () => form.rental_packages.push(makePackage("", ""));
const removePackage = (index) => form.rental_packages.splice(index, 1);

/* ------------------------ Image upload ------------------------ */
const onImageChange = (event) => {
  const file = event.target.files && event.target.files[0] ? event.target.files[0] : null;
  imageFile.value = file;
  imagePreview.value = file ? URL.createObjectURL(file) : "";
};

const imageUrl = (path) => {
  if (!path) return "";
  if (/^https?:\/\//i.test(path)) return path;
  return apiOrigin + (path.startsWith("/") ? path : "/" + path);
};

/* ------------------------ Validation ------------------------ */
const validateForm = () => {
  const list = [];

  if (!String(form.name || "").trim()) list.push("Machine name is required.");
  if (!(Number(form.duration_in_hour) > 0)) list.push("Duration in hour must be greater than 0.");
  if (form.daily_mining_amount === "" || Number(form.daily_mining_amount) < 0) {
    list.push("Daily mining amount is required.");
  }
  if (!form.rental_packages.length) list.push("At least one rental package is required.");

  const seenDays = new Set();
  form.rental_packages.forEach((pkg, index) => {
    const days = Number(pkg.duration_days);
    if (!(days >= 1)) list.push(`Package ${index + 1}: duration in days must be 1 or more.`);
    if (seenDays.has(days)) list.push(`Package ${index + 1}: duplicate duration in days (${days}).`);
    seenDays.add(days);
    if (pkg.price === "" || Number(pkg.price) < 0) list.push(`Package ${index + 1}: price is required.`);
  });

  ["duration", "power"].forEach((type) => {
    const cfg = form.boost_configs[type];
    const label = type === "duration" ? "Duration" : "Power";
    if (!(Number(cfg.max_level) >= 1)) list.push(`${label} boost: max level must be 1 or more.`);
    if ((cfg.levels || []).length !== Number(cfg.max_level)) {
      list.push(`${label} boost: configure all levels 1 to ${cfg.max_level}.`);
    }
    cfg.levels.forEach((row) => {
      if (Number(row.percentage) < 0) list.push(`${label} boost level ${row.level}: invalid percentage.`);
      if (row.level > 1 && Number(row.token_cost) < 0) {
        list.push(`${label} boost level ${row.level}: invalid token cost.`);
      }
    });
  });

  return list;
};

/* ------------------------ Save ------------------------ */
const buildPayload = () => ({
  id: form.id || undefined,
  name: String(form.name || "").trim(),
  offer_description: form.offer_description || "",
  daily_mining_amount: Number(form.daily_mining_amount) || 0,
  duration_in_hour: parseInt(form.duration_in_hour) || 0,
  status: Number(form.status),
  specifications: form.specifications
    .filter((s) => String(s.label || "").trim() || String(s.value || "").trim())
    .map((s) => ({ label: String(s.label || "").trim(), value: String(s.value || "").trim() })),
  rental_packages: form.rental_packages.map((pkg) => ({
    id: pkg.id || undefined,
    package_name: pkg.package_name || null,
    duration_days: parseInt(pkg.duration_days) || 0,
    price: Number(pkg.price) || 0,
    status: Number(pkg.status),
  })),
  boost_configs: {
    duration: {
      base_percentage: Number(form.boost_configs.duration.base_percentage) || 0,
      max_level: parseInt(form.boost_configs.duration.max_level) || 1,
      levels: form.boost_configs.duration.levels.map((row) => ({
        level: Number(row.level),
        percentage: row.level === 1 ? Number(form.boost_configs.duration.base_percentage) || 0 : Number(row.percentage) || 0,
        token_cost: row.level === 1 ? 0 : Number(row.token_cost) || 0,
      })),
    },
    power: {
      base_percentage: Number(form.boost_configs.power.base_percentage) || 0,
      max_level: parseInt(form.boost_configs.power.max_level) || 1,
      levels: form.boost_configs.power.levels.map((row) => ({
        level: Number(row.level),
        percentage: row.level === 1 ? Number(form.boost_configs.power.base_percentage) || 0 : Number(row.percentage) || 0,
        token_cost: row.level === 1 ? 0 : Number(row.token_cost) || 0,
      })),
    },
  },
});

const success_noti = () => {
  const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 1500,
    timerProgressBar: true,
  });
  Toast.fire({
    icon: "success",
    title: props.mode === "edit" ? "Machine updated successfully." : "Machine added successfully.",
  });
};

const saveData = () => {
  errors.value = [];
  const clientErrors = validateForm();
  if (clientErrors.length) {
    errors.value = clientErrors;
    window.scrollTo({ top: 0, behavior: "smooth" });
    return;
  }

  saving.value = true;
  const formData = new FormData();
  formData.append("payload", JSON.stringify(buildPayload()));
  if (imageFile.value) formData.append("image", imageFile.value);

  const url = props.mode === "edit" ? "/category/editMiningCategory" : "/category/inserMiningCategory";

  axios
    .post(url, formData, { headers: { "Content-Type": "multipart/form-data" } })
    .then(() => {
      success_noti();
      router.push({ path: "/setting/mining-category-list" });
    })
    .catch((error) => {
      if (error.response && error.response.status === 422) {
        if (error.response.data.errors) {
          errors.value = Object.values(error.response.data.errors).flat();
        }
        if (error.response.data.errors_name) {
          errors.value.push(error.response.data.errors_name);
        }
      } else {
        console.error("An error occurred:", error);
        errors.value = [error.response?.data?.message || "Something went wrong while saving."];
      }
      window.scrollTo({ top: 0, behavior: "smooth" });
    })
    .finally(() => {
      saving.value = false;
    });
};

/* ------------------------ Load for edit ------------------------ */
const loadMachine = async () => {
  if (props.mode !== "edit" || !props.machineId) return;

  try {
    const response = await axios.get(`/category/minningCategoryrow/${props.machineId}`);
    const data = response.data?.data;
    if (!data) {
      loadError.value = "Mining machine not found.";
      return;
    }

    form.id = data.id;
    form.name = data.name || "";
    form.offer_description = data.offer_description || "";
    form.daily_mining_amount = data.daily_mining_amount ?? "";
    form.duration_in_hour = data.duration_in_hour ?? "";
    form.status = Number(data.status ?? 1);
    form.specifications = Array.isArray(data.specifications) ? data.specifications.map((s) => ({ ...s })) : [];

    if (Array.isArray(data.rental_packages) && data.rental_packages.length) {
      form.rental_packages = data.rental_packages.map((p) => ({
        id: p.id,
        package_name: p.package_name || "",
        duration_days: p.duration_days,
        price: p.price,
        status: Number(p.status ?? 1),
      }));
    }

    ["duration", "power"].forEach((type) => {
      const cfg = data.boost_configs && data.boost_configs[type];
      if (!cfg) return;
      form.boost_configs[type].base_percentage = Number(cfg.base_percentage ?? 10);
      form.boost_configs[type].max_level = Number(cfg.max_level || 10);
      if (Array.isArray(cfg.levels) && cfg.levels.length) {
        form.boost_configs[type].levels = cfg.levels.map((row) => ({
          level: Number(row.level),
          percentage: Number(row.percentage ?? 0),
          token_cost: Number(row.token_cost ?? 0),
        }));
      } else {
        resizeLevels(type);
      }
    });

    if (data.image) {
      imagePreview.value = imageUrl(data.image);
    }
  } catch (error) {
    loadError.value = error.response?.data?.message || "Could not load the mining machine.";
  }
};

onMounted(() => {
  loadMachine();
});
</script>

<style scoped>
.required-label::after {
  content: "\2605";
  color: red;
  margin-right: 4px;
}

.error-message {
  margin: 0.2em 0;
}

table input.form-control {
  min-width: 90px;
}
</style>
