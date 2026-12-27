<template>
  <title>User List</title>
  <div class="al-page">
    <div class="content-wrapper">
      <section class="content mt-3">
        <div class="container-fluid">
          <!-- ── Search ─────────────────────────────────────────────── -->
          <div class="card ul-card">
            <div class="card-body ul-filter">
              <div class="row align-items-center">
                <div class="col-lg-7 col-md-9 col-12 mb-2 mb-md-0 position-relative">
                  <label class="ul-label">Search user</label>
                  <div class="input-group ul-search-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="fas fa-search"></i></span>
                    </div>
                    <input type="text" class="form-control" v-model="searchQuery"
                      placeholder="Email, name, phone or user ID.." autocomplete="off" @input="onSearchInput"
                      @focus="showSuggestions = suggestions.length > 0" @blur="hideSuggestions" />
                    <div class="input-group-append" v-if="selectedUser">
                      <button class="btn btn-primary" type="button" @click="openFilter">
                        <i class="fas fa-filter"></i> Filter
                      </button>
                    </div>
                  </div>

                  <!-- autocomplete dropdown -->
                  <div v-if="showSuggestions" class="ul-suggest shadow-sm">
                    <div v-if="searchLoading" class="ul-suggest__loading">
                      <i class="fas fa-spinner fa-spin mr-1"></i> Searching...
                    </div>
                    <template v-else>
                      <div v-if="suggestions.length === 0" class="ul-suggest__empty">
                        <i class="fas fa-inbox mr-1"></i> No users found
                      </div>
                      <div v-for="u in suggestions" :key="u.id" class="ul-suggest__item"
                        @mousedown.prevent="selectSuggestion(u)">
                        <div class="ul-suggest__main">{{ u.email || "—" }}</div>
                      </div>
                    </template>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- ── User details ───────────────────────────────────────── -->
  <div v-if="showFilter" class="card ul-card ul-details mt-3" id="details">
    <div class="card-body">
      <!-- Header -->
      <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3 ul-modal__head">
        <div class="ul-modal__ident">
          <span class="ul-avatar ul-avatar--lg" :class="details.status === 'Active' ? 'ul-avatar--on' : ''">
            {{ initials(details.name) }}
          </span>
          <div class="ul-modal__who">
            <div class="ul-modal__id">#{{ padId(details.user_id) }}</div>
            <h5 class="mb-0" id="detailsTitle">{{ details.name || "User details" }}</h5>
            <small class="ul-modal__sub">{{ details.email || "—" }}</small>
          </div>
        </div>

        <div class="ul-modal__right">
          <div class="ul-modal__bal">
            <span class="ul-modal__bal-item">
              <span class="ul-modal__bal-label">OCN Token</span>
              <span class="ul-modal__bal-value">{{ money(details.ocn_token) }}</span>
            </span>
            <span class="ul-modal__bal-item">
              <span class="ul-modal__bal-label">USDT</span>
              <span class="ul-modal__bal-value">{{ money((details.ocn_token || 0) * (details.currentPrice_top || 0)) }}</span>
            </span>
          </div>
          
        </div>
      </div>

      <!-- Tabs -->
      <div class="ul-tabs" role="tablist">
        <button v-for="tab in tabs" :key="tab.key" type="button" role="tab" class="ul-tab"
          :class="{ active: activeTab === tab.key }" :aria-selected="activeTab === tab.key"
          @click="activeTab = tab.key">
          <i :class="tab.icon"></i>{{ tab.label }}
        </button>
      </div>

      <div class="pt-3">
        <div class="text-center py-5" v-if="detailsLoading">
          <Loader />
        </div>

        <template v-else>
          <!-- ══════════════════ PROFILE ══════════════════ -->
          <div v-if="activeTab === 'profile'">
            <h6 class="ul-section"><i class="fas fa-user"></i> Basic Information</h6>
            <div class="row">
              <div class="col-md-6">
                <table class="table ul-kv mb-3">
                  <tbody>
                    <tr>
                      <td>User ID</td>
                      <td class="ul-mono">{{ padId(details.user_id) }}</td>
                    </tr>
                    <tr>
                      <td>User Name</td>
                      <td>{{ details.name || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Email</td>
                      <td>{{ details.email || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Phone</td>
                      <td>{{ details.phone_number || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Invite Code</td>
                      <td>
                        <span class="ul-mono">{{ details.invite_code || "—" }}</span>
                        <button v-if="details.invite_code" type="button" class="ul-copy" title="Copy invite code"
                          @click="copyText(details.invite_code)">
                          <i class="far fa-copy"></i>
                        </button>
                      </td>
                    </tr>
                    
                  </tbody>
                </table>
              </div>
              <div class="col-md-6">
                <table class="table ul-kv mb-3">
                  <tbody>
                    <tr>
                      <td>Real Name</td>
                      <td>{{ details.real_name || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Role</td>
                      <td>{{ details.rulename || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Show Password</td>
                      <td>{{ details.show_password || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Email Verified</td>
                      <td>
                        <span class="badge ul-badge"
                          :class="details.email_verified === 'Verified' ? 'ul-badge--ok' : 'ul-badge--warn'">
                          {{ details.email_verified || "—" }}
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <td>Telegram</td>
                      <td>{{ details.userInfo_4 || "—" }}</td>
                    </tr>
                    <tr>
                      <td>WhatsApp</td>
                      <td>{{ details.userInfo_5 || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Gender / DOB</td>
                      <td>
                        {{ details.gender || "—" }}
                        <template v-if="details.date_of_birth"> &middot; {{ details.date_of_birth }}</template>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <table class="table ul-kv mb-3">
              <tbody>
                <tr>
                  <td>Wallet Address</td>
                  <td>
                    <template v-if="details.address">
                      <span class="ul-mono ul-break">{{ details.address }}</span>
                      <button type="button" class="ul-copy" title="Copy wallet address"
                        @click="copyText(details.address)">
                        <i class="far fa-copy"></i>
                      </button>
                    </template>
                    <template v-else>—</template>
                  </td>
                </tr>
              </tbody>
            </table>

            <!-- Inviter -->
            <h6 class="ul-section"><i class="fas fa-user-friends"></i> Inviter Information</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>User Name</td><td>{{ details.invite_user_1 || "—" }}</td></tr>
                <tr><td>Phone</td><td>{{ details.invite_user_2 || "—" }}</td></tr>
                <tr><td>Email</td><td>{{ details.invite_user_3 || "—" }}</td></tr>
              </tbody>
            </table>

            <!-- Date & Time -->
            <h6 class="ul-section"><i class="fas fa-clock"></i> Date &amp; Time</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>Registration</td><td>{{ fmtDate(details.created_at) }}</td></tr>
                <tr><td>Last Login</td><td>{{ fmtDate(details.lastlogin_datetime) }}</td></tr>
                <tr><td>Last Updated</td><td>{{ fmtDate(details.updated_at) }}</td></tr>
              </tbody>
            </table>

            <!-- IP -->
            <h6 class="ul-section"><i class="fas fa-network-wired"></i> IP Information</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr>
                  <td>Registration IP</td>
                  <td>
                    <span class="ul-mono">{{ details.register_ip || "—" }}</span>
                    <div class="ul-meta">{{ details.register_country || "—" }}</div>
                  </td>
                </tr>
                <tr>
                  <td>Last Login IP</td>
                  <td>
                    <span class="ul-mono">{{ details.lastlogin_ip || "—" }}</span>
                    <div class="ul-meta">{{ details.lastlogin_country || "—" }}</div>
                  </td>
                </tr>
              </tbody>
            </table>

            <!-- KYC -->
            <h6 class="ul-section"><i class="fas fa-id-card"></i> KYC Information</h6>
            <div class="ul-kyc">
              <div class="ul-kyc__head">
                <span class="ul-kyc__title">KYC Document</span>
                <span class="badge ul-badge"
                  :class="details.kyc_status === 'Submitted' ? 'ul-badge--ok' : 'ul-badge--muted'">
                  {{ details.kyc_status || "Not submitted" }}
                </span>
              </div>
              <div v-if="details.u_details_kyc" class="ul-kyc__thumb">
                <img :src="details.u_details_kyc" alt="KYC document" @click="kycPreview = details.u_details_kyc" />
                <div class="ul-meta mt-1">Click the image to view it larger.</div>
              </div>
              <div v-else class="ul-kyc__empty">
                <i class="fas fa-file-image"></i>
                No KYC document is available for this user.
              </div>
            </div>
          </div>

          <!-- ══════════════════ DEPOSIT ══════════════════ -->
          <div v-else-if="activeTab === 'deposit'">
            <h6 class="ul-section"><i class="fas fa-hand-holding-usd"></i> Deposit Summary</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>Total Deposit</td><td class="ul-fin--gain">{{ details.total_success_deposit || "$0.00" }} USDT</td></tr>
                <tr><td>Current Balance</td><td>{{ money(details.total_airdrop) }} USD</td></tr>
                <tr><td>Wallet Balance</td><td>{{ money(details.wallet_balance) }} (stored)</td></tr>
                <tr><td>USDT Balance</td><td>{{ money(details.usdt_amount) }} USDT</td></tr>
              </tbody>
            </table>
            <p class="text-muted ul-note">Deposit history is in the deposit management page.</p>
          </div>

          <!-- ══════════════════ LOAN ══════════════════ -->
          <div v-else-if="activeTab === 'loan'">
            <h6 class="ul-section"><i class="fas fa-file-signature"></i> Loan Summary</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>Outstanding Loan</td><td class="ul-fin--out">{{ money(details.loan_balance) }} USDT</td></tr>
                <tr><td>Approved</td><td>{{ money(details.loan_approved) }} USDT</td></tr>
                <tr><td>Repaid</td><td class="ul-fin--gain">{{ money(details.loan_returned) }} USDT</td></tr>
                <tr><td>Awaiting Review</td><td>{{ details.loan_pending_count || 0 }} ({{ money(details.loan_pending_amount) }} USDT)</td></tr>
                <tr><td>Total Requests</td><td>{{ details.loan_request_count || 0 }}</td></tr>
                <tr><td>Rejected</td><td>{{ details.loan_rejected_count || 0 }}</td></tr>
              </tbody>
            </table>
            <p class="text-muted ul-note">Balance = approved &minus; repaid</p>
          </div>

          <!-- ══════════════════ TRADE ══════════════════ -->
          <div v-else-if="activeTab === 'trade'">
            <h6 class="ul-section"><i class="fas fa-chart-line"></i> Trade Summary</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>Trade Profit</td><td class="ul-fin--gain">{{ details.total_profit || "$0.00" }} USD</td></tr>
                <tr><td>Buying OCN</td><td>&mdash; (not in API)</td></tr>
                <tr><td>Running Trade</td><td>&mdash; (not in API)</td></tr>
                <tr><td>Mining Machine Expense</td><td class="ul-fin--out">{{ details.total_expense || "$0.00" }} USD</td></tr>
              </tbody>
            </table>
            <p class="text-muted ul-note">The current API does not return open trade or OCN buy records for this user.</p>
          </div>

          <!-- ══════════════════ REWARD ══════════════════ -->
          <div v-else-if="activeTab === 'reward'">
            <h6 class="ul-section"><i class="fas fa-gift"></i> Reward Summary</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>Register Bonus</td><td class="ul-fin--gain">{{ details.register_bonus || "$0.00" }} USD</td></tr>
                <tr><td>Reward UIC (+)</td><td class="ul-fin--gain">{{ details.adj_type_sum || "UIC: 0.00" }}</td></tr>
                <tr><td>Reward UIC (&minus;)</td><td class="ul-fin--out">{{ details.adj_type_minus || "UIC: 0.00" }}</td></tr>
              </tbody>
            </table>
          </div>

          <!-- ══════════════════ COMMISSION ══════════════════ -->
          <div v-else-if="activeTab === 'commission'">
            <h6 class="ul-section"><i class="fas fa-sitemap"></i> Commission Summary</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>Total Commission</td><td>{{ details.total_commission || "$0.00" }} USD</td></tr>
              </tbody>
            </table>
          </div>

          <!-- ══════════════════ OCN ══════════════════ -->
          <div v-else-if="activeTab === 'ocn'">
            <h6 class="ul-section"><i class="fas fa-coins"></i> OCN / UIC Summary</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>UIC Balance</td><td>{{ money(details.uic_amount) }} UIC</td></tr>
                <tr><td>Wallet Balance</td><td>{{ money(details.wallet_balance) }} (stored)</td></tr>
                <tr><td>USDT Balance</td><td>{{ money(details.usdt_amount) }} USDT</td></tr>
                <tr><td>Mining Expense</td><td>{{ details.total_expense || "$0.00" }} USD</td></tr>
                <tr><td>Max Supply</td><td>{{ details.maximum_supply }} UIC</td></tr>
                <tr><td>Total Supply</td><td>{{ details.total_supply }} UIC</td></tr>
                <tr><td>Circulating</td><td>{{ details.circulatingSupply }} UIC</td></tr>
                <tr><td>Market Cap</td><td>{{ details.marketCap }}</td></tr>
                <tr><td>Price</td><td>{{ details.currentPrice_top }} USDT</td></tr>
              </tbody>
            </table>

            <h6 class="ul-section"><i class="fas fa-exchange-alt"></i> Swap Transaction History</h6>
            <div class="table-responsive">
              <table class="table ul-table ul-table--mini mb-0">
                <thead>
                  <tr>
                    <th>SL</th>
                    <th>From</th>
                    <th>To</th>
                    <th class="text-right">Date</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(tran, index) in details.swap_tran" :key="tran.id">
                    <td class="text-muted">{{ index + 1 }}</td>
                    <td>{{ tran.frm_amount }} {{ tran.wallet_type_frm }}</td>
                    <td>{{ tran.to_amount }} {{ tran.wallet_type_to }}</td>
                    <td class="text-right text-muted">{{ tran.created_at }}</td>
                  </tr>
                  <tr v-if="!details.swap_tran || details.swap_tran.length === 0">
                    <td colspan="4" class="text-center text-muted ul-empty">No swap transactions yet.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- ══════════════════ WITHDRAWAL ══════════════════ -->
          <div v-else-if="activeTab === 'withdrawal'">
            <h6 class="ul-section"><i class="fas fa-money-bill-wave"></i> Withdrawal Summary</h6>
            <table class="table ul-kv mb-3">
              <tbody>
                <tr><td>Withdrawal (USDT)</td><td class="ul-fin--out">{{ money(withdrawUsdt(details)) }} USDT</td></tr>
                <tr><td>Withdrawal (UIC)</td><td>{{ money(withdrawUic(details)) }} UIC</td></tr>
                <tr><td>API Value (raw)</td><td>{{ details.total_success_withdraw || "—" }}</td></tr>
              </tbody>
            </table>
            <p class="text-muted ul-note">Withdrawal history is in the withdrawal management page.</p>
          </div>
        </template>
      </div>

      <div class="d-flex justify-content-end mt-3" style="gap:8px;">
        <button type="button" class="btn btn-light" @click="showFilter = false">Hide</button>
        <button type="button" class="btn btn-warning" :disabled="!details.user_id" @click="edit(details.user_id)">
          <i class="fas fa-pen"></i> Edit
        </button>
        <button type="button" class="btn btn-info" :disabled="!details.user_id"
          @click="changePass(details.user_id)">
          <i class="fas fa-key"></i> Change password
        </button>
        <button type="button" class="btn btn-danger" :disabled="!details.user_id" @click="deactivateSelected">
          <i class="fas fa-trash-alt"></i> Deactivate
        </button>
      </div>
    </div>
  </div>

  <!-- KYC lightbox -->
  <div v-if="kycPreview" class="ul-lightbox" @click="kycPreview = ''">
    <button type="button" class="ul-lightbox__close" @click.stop="kycPreview = ''">&times;</button>
    <img :src="kycPreview" alt="KYC document preview" @click.stop />
  </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from "vue";
import axios from "axios";
import swal from "sweetalert2";

definePageMeta({
  middleware: "is-logged-out",
  title: "User List",
});

const router = useRouter();

const loading = ref(false);
const currentPage = ref(1);
const pageSize = 10;
const totalPages = ref(0);
const totalRecords = ref(0);
const activeCount = ref(0);
const hasSearched = ref(false);
const inactiveCount = ref(0);
const productdata = ref([]);

const searchQuery = ref("");
const selectedFilter = ref("1");
const selectedUser = ref(null);
const suggestions = ref([]);
const showSuggestions = ref(false);
const searchLoading = ref(false);
const showFilter = ref(false);
const activeSearch = ref("");
let searchTimer = null;

// ── Details ──────────────────────────────────────────────────────
const detailsLoading = ref(false);
const activeTab = ref("profile");
const kycPreview = ref("");

const tabs = [
  { key: "profile", label: "Profile", icon: "fas fa-user" },
  { key: "deposit", label: "Deposit", icon: "fas fa-hand-holding-usd" },
  { key: "loan", label: "Loan", icon: "fas fa-file-signature" },
  { key: "trade", label: "Trade", icon: "fas fa-chart-line" },
  { key: "reward", label: "Reward", icon: "fas fa-gift" },
  { key: "commission", label: "Commission", icon: "fas fa-sitemap" },
  { key: "ocn", label: "OCN", icon: "fas fa-coins" },
  { key: "withdrawal", label: "Withdrawal", icon: "fas fa-money-bill-wave" },
];

const emptyDetails = {
  user_id: "",
  name: "",
  rulename: "",
  status: "",
  email: "",
  ocn_token: 0,
  currentPrice_top: 0,
  swap_tran: [],
};
const details = ref({ ...emptyDetails });

// ── Per-row financial cache (from the existing details endpoint) ─
const financials = reactive({});
const finQueue = [];
let finRunning = 0;
const FIN_MAX = 4;

const fin = (id) => financials[String(id)];

const runFinQueue = () => {
  while (finRunning < FIN_MAX && finQueue.length) {
    const id = finQueue.shift();
    finRunning++;
    axios
      .get(`/user/findUserDetails`, { params: { id } })
      .then((res) => {
        financials[String(id)] = res.data || { error: true };
      })
      .catch(() => {
        financials[String(id)] = { error: true };
      })
      .finally(() => {
        finRunning--;
        runFinQueue();
      });
  }
};

const queueFinancials = (items) => {
  items.forEach((it) => {
    if (financials[String(it.id)] === undefined && !finQueue.includes(it.id)) {
      finQueue.push(it.id);
    }
  });
  runFinQueue();
};

// ── Helpers ──────────────────────────────────────────────────────
const toNum = (value) => {
  if (value === null || value === undefined || value === "") return 0;
  const n = Number(String(value).replace(/[^0-9.-]/g, ""));
  return Number.isFinite(n) ? n : 0;
};

const money = (value, prefix = "$") => {
  if (value === null || value === undefined || value === "") return `${prefix}0.00`;
  const n = toNum(value);
  return prefix + n.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};

// "UIC:0.00, USDT: 12.00" -> USDT amount
const withdrawUsdt = (d) => {
  const raw = d && d.total_success_withdraw ? String(d.total_success_withdraw) : "";
  const m = raw.match(/USDT:\s*([0-9,.-]+)/);
  return m ? toNum(m[1]) : 0;
};
const withdrawUic = (d) => {
  const raw = d && d.total_success_withdraw ? String(d.total_success_withdraw) : "";
  const m = raw.match(/UIC:\s*([0-9,.-]+)/);
  return m ? toNum(m[1]) : 0;
};

const padId = (id) => {
  if (id === null || id === undefined || id === "") return "—";
  return String(id).padStart(4, "0");
};

// "2026-Dec-20 11:45:55" or "2026-12-20 11:45:55" -> "20/12/2026 (11:45:55)"
const MONTHS = { jan: 1, feb: 2, mar: 3, apr: 4, may: 5, jun: 6, jul: 7, aug: 8, sep: 9, oct: 10, nov: 11, dec: 12 };
const parseDate = (value) => {
  if (!value) return null;
  const s = String(value).trim();
  let m = s.match(/^(\d{4})-([A-Za-z]{3})-(\d{1,2})[ T](\d{1,2}):(\d{2})(?::(\d{2}))?/);
  if (m) {
    const mo = MONTHS[m[2].toLowerCase()];
    if (mo) {
      return {
        d: m[3].padStart(2, "0"),
        mo: String(mo).padStart(2, "0"),
        y: m[1],
        t: `${m[4].padStart(2, "0")}:${m[5]}:${m[6] || "00"}`,
      };
    }
  }
  m = s.match(/^(\d{4})-(\d{1,2})-(\d{1,2})[ T](\d{1,2}):(\d{2})(?::(\d{2}))?/);
  if (m) {
    return {
      d: m[3].padStart(2, "0"),
      mo: m[2].padStart(2, "0"),
      y: m[1],
      t: `${m[4].padStart(2, "0")}:${m[5]}:${m[6] || "00"}`,
    };
  }
  return null;
};
const fmtDate = (value) => {
  const p = parseDate(value);
  if (!p) return value || "—";
  return `${p.d}/${p.mo}/${p.y} (${p.t})`;
};

// Stable colour per user id
const AVATAR_COLORS = ["#0d6efd", "#6f42c1", "#0d9488", "#e8590c", "#c2255c", "#2b8a3e", "#1c7ed6", "#5f3dc4"];
const avatarColor = (id) => {
  const n = Math.abs(Number(id) || 0);
  return AVATAR_COLORS[n % AVATAR_COLORS.length];
};

const initials = (name) => {
  const parts = String(name || "")
    .trim()
    .split(/\s+/)
    .filter(Boolean);
  if (!parts.length) return "?";
  return (parts[0][0] + (parts[1] ? parts[1][0] : "")).toUpperCase();
};

const filterLabel = (v) => {
  if (v === "1") return "Active only";
  if (v === "0") return "Inactive only";
  if (v === "") return "All statuses";
  return String(v);
};

const statusClass = (status) => {
  const v = String(status || "").trim().toLowerCase();
  if (v === "active") return "ul-badge--ok";
  if (v === "inactive") return "ul-badge--off";
  if (v === "pending") return "ul-badge--warn";
  return "ul-badge--muted";
};

// Invite link domain is dynamic: it uses NUXT_PUBLIC_SITE_URL when set,
// otherwise the domain of the current browser window.
const config = useRuntimeConfig();
const siteBase = () => {
  const fromEnv = String(config.public.siteURL || "").trim();
  if (fromEnv) return fromEnv.replace(/\/+$/, "");
  return process.client ? window.location.origin : "";
};
const inviteLink = computed(() => {
  if (!details.value.invite_code) return "";
  const base = siteBase();
  return base ? `${base}/invite-code/?code=${details.value.invite_code}` : "";
});

const copyText = async (text) => {
  if (!text) return;
  let ok = false;
  try {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(text);
      ok = true;
    }
  } catch (e) {
    ok = false;
  }
  if (!ok) {
    try {
      const el = document.createElement("textarea");
      el.value = text;
      el.style.position = "fixed";
      el.style.opacity = "0";
      document.body.appendChild(el);
      el.select();
      ok = document.execCommand("copy");
      document.body.removeChild(el);
    } catch (e) {
      ok = false;
    }
  }
  if (ok) {
    swal.fire({ toast: true, position: "top-end", icon: "success", title: "Copied", timer: 1200, showConfirmButton: false });
  } else {
    swal.fire({ toast: true, position: "top-end", icon: "error", title: "Copy failed", timer: 1500, showConfirmButton: false });
  }
};

const totalCount = computed(() => activeCount.value + inactiveCount.value);
const rangeStart = computed(() =>
  totalRecords.value === 0 ? 0 : (currentPage.value - 1) * pageSize + 1
);
const rangeEnd = computed(() => Math.min(currentPage.value * pageSize, totalRecords.value));

// ── Data fetching ────────────────────────────────────────────────
const fetchData = async (page) => {
  if (!page || page < 1) page = 1;
  if (totalPages.value > 0 && page > totalPages.value) page = totalPages.value;
  try {
    loading.value = true;
    const response = await axios.get(`/user/allUsers`, {
      params: {
        page,
        pageSize,
        searchQuery: searchQuery.value,
        selectedFilter: selectedFilter.value,
      },
    });
    productdata.value = response.data.data || [];
    totalRecords.value = response.data.total_records || 0;
    totalPages.value = response.data.total_pages || 0;
    currentPage.value = response.data.current_page || page;
    activeCount.value = response.data.active_records || 0;
    inactiveCount.value = response.data.inactive_records || 0;
    hasSearched.value = true;
    queueFinancials(productdata.value);
  } catch (error) {
    console.error("Error loading users:", error);
  } finally {
    loading.value = false;
  }
};

// ── Search & autocomplete ────────────────────────────────────────
const hideSuggestions = () => {
  setTimeout(() => (showSuggestions.value = false), 150);
};

const onSearchInput = () => {
  // Typing again clears the selected user, so the Filter button hides.
  if (selectedUser.value) {
    selectedUser.value = null;
    showFilter.value = false;
  }
  const term = searchQuery.value.trim();
  if (searchTimer) clearTimeout(searchTimer);
  if (term.length < 1) {
    suggestions.value = [];
    showSuggestions.value = false;
    searchLoading.value = false;
    return;
  }
  showSuggestions.value = true;
  searchLoading.value = true;
  searchTimer = setTimeout(async () => {
    try {
      const res = await axios.get(`/user/allUsers`, {
        params: { page: 1, pageSize: 10, searchQuery: term, selectedFilter: "" },
      });
      // Keep only matches when the query is still the same.
      if (term === searchQuery.value.trim()) {
        suggestions.value = res.data.data || [];
        searchLoading.value = false;
      }
    } catch (error) {
      console.error("Error searching users:", error);
      suggestions.value = [];
      searchLoading.value = false;
    }
  }, 400);
};

const selectSuggestion = async (user) => {
  selectedUser.value = user;
  searchQuery.value = user.email || user.name || "";
  showSuggestions.value = false;
  suggestions.value = [];
  await openFilter();
};

const openFilter = async () => {
  if (!selectedUser.value) return;
  activeSearch.value = searchQuery.value.trim();
  await getDetails(selectedUser.value.id);
};

const filterData = () => {
  activeSearch.value = searchQuery.value.trim();
  fetchData(1);
};

const resetFilters = () => {
  searchQuery.value = "";
  selectedFilter.value = "1";
  activeSearch.value = "";
  selectedUser.value = null;
  showFilter.value = false;
  fetchData(1);
};

const getDetails = async (id) => {
  showFilter.value = true;
  details.value = { ...emptyDetails };
  activeTab.value = "profile";
  kycPreview.value = "";
  detailsLoading.value = true;
  try {
    const response = await axios.get(`/user/findUserDetails`, { params: { id } });
    details.value = response.data || { ...emptyDetails };
    if (!Array.isArray(details.value.swap_tran)) details.value.swap_tran = [];
    if (details.value.user_id) financials[String(details.value.user_id)] = details.value;
  } catch (error) {
    console.error("Error loading user details:", error);
    swal.fire("Error", "Could not load user details.", "error");
  } finally {
    detailsLoading.value = false;
  }
};

// ── Row actions ──────────────────────────────────────────────────
const edit = (id) => {
  if (!id) return;
  router.push({ path: "/usermanagement/useredit", query: { parameter: id } });
};

const changePass = (id) => {
  if (!id) return;
  router.push({ path: "/usermanagement/changePassword", query: { parameter: id } });
};

const deactivateSelected = async () => {
  if (!details.value.user_id) return;
  await deactivate({ id: details.value.user_id, name: details.value.name });
};

const deactivate = async (item) => {
  const result = await swal.fire({
    title: "Delete user?",
    text: `${item.name} will be deactivated and can no longer sign in.`,
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Yes, deactivate",
    cancelButtonText: "Cancel",
  });
  if (!result.isConfirmed) return;

  try {
    await axios.get(`/user/inactiveUser`, { params: { user_id: item.id } });
    await swal.fire({ icon: "success", title: "User deactivated.", timer: 1500, showConfirmButton: false });
    delete financials[String(item.id)];
    showFilter.value = false;
    selectedUser.value = null;
  } catch (error) {
    console.error("Error deactivating user:", error);
    swal.fire("Error", "Could not update the user.", "error");
  }
};

// ── Pagination ───────────────────────────────────────────────────
const displayedPages = computed(() => {
  const maxDisplayedPages = 10;
  const startPage = Math.max(1, currentPage.value - Math.floor(maxDisplayedPages / 2));
  const endPage = Math.min(totalPages.value, startPage + maxDisplayedPages - 1);
  return Array.from({ length: Math.max(endPage - startPage + 1, 0) }, (_, i) => startPage + i);
});
</script>

<style scoped>
.small,
small,
.form-control,
.input-group-text,
.btn,
.badge,
.table th,
.table td {
  font-size: 13px;
}

.ul-details { font-size: 13px; }

.ul-mono {
  font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
  font-variant-numeric: tabular-nums;
}

/* Cards and search */
.ul-card {
  border: 1px solid #e4e7eb;
  border-radius: 6px;
  box-shadow: none;
  margin-bottom: 10px;
}
.ul-filter { padding: 0.75rem 0.9rem; }
.ul-label {
  display: block;
  margin-bottom: 4px;
  font-size: 13px;
  font-weight: 600;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

/* Autocomplete */
.ul-suggest {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  z-index: 1050;
  margin-top: 4px;
  background: #fff;
  border: 1px solid #dee2e6;
  border-radius: 6px;
  max-height: 260px;
  overflow-y: auto;
}
.ul-suggest__loading,
.ul-suggest__empty {
  padding: 10px 12px;
  font-size: 13px;
  color: #6c757d;
}
.ul-suggest__item {
  padding: 8px 12px;
  cursor: pointer;
  border-bottom: 1px solid #f1f3f5;
}
.ul-suggest__item:hover { background: #f8f9fa; }
.ul-suggest__item:last-child { border-bottom: none; }
.ul-suggest__main { font-size: 13px; font-weight: 600; }

/* Details header */
.ul-modal__head {
  align-items: center;
  flex-wrap: wrap;
  gap: 8px 12px;
  padding: 0.85rem 1.1rem;
  border-radius: 6px 6px 0 0;
  background: #1f2937;
  color: #fff;
}
.ul-modal__ident { display: flex; align-items: center; min-width: 0; }
.ul-modal__who { min-width: 0; margin-left: 12px; }
.ul-modal__id {
  font-size: 13px;
  color: #9ca3af;
  letter-spacing: 0.04em;
}
.ul-modal__head h5 {
  font-size: 13px;
  font-weight: 400;
  color: #fff;
  line-height: 1.25;
  word-break: break-word;
}
.ul-modal__sub {
  display: block;
  color: #9ca3af !important;
  word-break: break-word;
}
.ul-modal__right {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-left: auto;
}
.ul-modal__bal {
  display: flex;
  flex-direction: row;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  gap: 4px 16px;
  padding: 4px 12px;
  border-radius: 6px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.14);
}
.ul-modal__bal-item {
  display: inline-flex;
  align-items: baseline;
  gap: 6px;
  white-space: nowrap;
}
.ul-modal__bal-label {
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: #9ca3af;
}
.ul-modal__bal-value {
  font-size: 13px;
  color: #6ee7a0;
  line-height: 1.25;
  font-variant-numeric: tabular-nums;
}
.ul-modal__tags { display: flex; gap: 6px; }
.ul-modal__head .close {
  color: #fff;
  text-shadow: none;
  opacity: 0.7;
  padding: 0 0 0 6px;
}
.ul-modal__head .close:hover { opacity: 1; }

/* Badges */
.ul-badge {
  font-size: 13px;
  font-weight: 400;
  padding: 0.32em 0.7em;
  border-radius: 4px;
  min-width: 70px;
  display: inline-block;
  text-align: center;
}
.ul-badge--ok { background: #d1f2dd; color: #146c43; }
.ul-badge--off { background: #fbdde1; color: #b02a37; }
.ul-badge--warn { background: #fdecc8; color: #997404; }
.ul-badge--muted { background: #e9ecef; color: #495057; }
.ul-badge--dark { background: #343a40; color: #fff; min-width: 0; }

/* Avatar */
.ul-avatar {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: #eef1f5;
  color: #6b7280;
  font-size: 13px;
}
.ul-avatar--on { background: #198754; color: #fff; }
.ul-avatar--lg {
  width: 46px;
  height: 46px;
  flex: 0 0 46px;
  border: 2px solid rgba(255, 255, 255, 0.35);
}

/* Tabs */
.ul-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 2px;
  padding: 0 0.75rem;
  background: #f8fafc;
  border-bottom: 1px solid #e4e7eb;
}
.ul-tab {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 10px 12px;
  border: 0;
  border-bottom: 2px solid transparent;
  background: transparent;
  color: #6b7280;
  font-size: 13px;
  cursor: pointer;
  white-space: nowrap;
}
.ul-tab i { font-size: 12px; color: #9aa3af; }
.ul-tab:hover,
.ul-tab.active,
.ul-tab.active i { color: #0d6efd; }
.ul-tab.active { border-bottom-color: #0d6efd; }

/* Sections */
.ul-details .row > [class*="col-"] { padding-top: 0; padding-bottom: 0; }
.ul-section {
  display: flex;
  align-items: center;
  margin: 1.2rem 0 0.6rem;
  padding-bottom: 0.4rem;
  border-bottom: 2px solid #eef0f3;
  font-size: 13px;
  font-weight: 400;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #374151;
}
.ul-section:first-child { margin-top: 0; }
.ul-section i {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 24px;
  height: 24px;
  margin-right: 8px;
  border-radius: 5px;
  background: #eef6ff;
  color: #0d6efd;
}
.ul-note { font-size: 13px; margin-bottom: 0.9rem; }
.ul-meta { font-size: 13px; color: #9aa3af; }

/* Key/value tables */
.ul-kv { border-color: #eef0f3; }
.ul-kv td {
  padding: 0.45rem 0.55rem;
  border-color: #f1f3f5;
  vertical-align: top;
}
.ul-kv td:first-child {
  color: #6b7280;
  white-space: nowrap;
  width: 38%;
}
.ul-kv td:last-child {
  color: #111827;
  font-weight: 500;
  text-align: right;
  word-break: break-word;
}
.ul-kv td.ul-fin--gain { color: #198754; }
.ul-kv td.ul-fin--out { color: #dc3545; }
.ul-break,
.ul-link { word-break: break-all; }
.ul-link { color: #0d6efd; }
.ul-copy {
  margin-left: 6px;
  padding: 0 4px;
  border: 0;
  background: transparent;
  color: #6b7280;
  cursor: pointer;
  font-size: 13px;
  vertical-align: middle;
}
.ul-copy:hover { color: #0d6efd; }

/* KYC */
.ul-kyc {
  border: 1px solid #e4e7eb;
  border-radius: 6px;
  padding: 0.75rem;
  background: #f8fafc;
}
.ul-kyc__head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-bottom: 8px;
}
.ul-kyc__title { color: #374151; }
.ul-kyc__thumb img {
  display: block;
  max-width: 220px;
  max-height: 150px;
  border-radius: 5px;
  border: 1px solid #d7dce3;
  cursor: zoom-in;
  object-fit: contain;
  background: #fff;
}
.ul-kyc__empty {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #9aa3af;
  padding: 0.35rem 0;
}
.ul-kyc__empty i { font-size: 16px; }

/* Swap history table */
.ul-table {
  border: 1px solid #e4e7eb;
  border-radius: 6px;
  overflow: hidden;
}
.ul-table thead th {
  padding: 8px 10px;
  border: 0;
  background: #1f2937;
  color: #e5e7eb;
  font-weight: 400;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  white-space: nowrap;
}
.ul-table tbody td {
  padding: 8px 10px;
  border-color: #f1f3f5;
  vertical-align: middle;
}
.ul-empty { padding: 2rem 1rem !important; color: #9aa3b2 !important; }

/* KYC lightbox */
.ul-lightbox {
  position: fixed;
  inset: 0;
  z-index: 1080;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  background: rgba(17, 24, 39, 0.85);
  cursor: zoom-out;
}
.ul-lightbox img {
  max-width: 92vw;
  max-height: 90vh;
  border-radius: 6px;
  background: #fff;
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.45);
  object-fit: contain;
}
.ul-lightbox__close {
  position: absolute;
  top: 14px;
  right: 22px;
  border: 0;
  background: transparent;
  color: #fff;
  font-size: 34px;
  line-height: 1;
  cursor: pointer;
}

@media (max-width: 767.98px) {
  .ul-modal__right { width: 100%; justify-content: flex-start; }
  .ul-modal__bal { justify-content: flex-start; }
  .ul-tabs { flex-wrap: nowrap; overflow-x: auto; padding: 0 0.5rem; }
  .ul-kv td:first-child { width: 42%; white-space: normal; }
}
</style>