<template>
  <title>User List</title>
  <div class="al-page">
    <div class="content-wrapper">

      <section class="content mt-3">
        <div class="container-fluid">
          <!-- ── Toolbar ─────────────────────────────────────────────── -->
          <div class="card ul-card">
            <div class="card-body ul-filter">
              <div class="row align-items-center">
                <div class="col-lg-5 col-md-6 col-12 mb-2 mb-md-0">
                  <label class="ul-label">Search</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="fas fa-search"></i></span>
                    </div>
                    <input type="text" class="form-control" v-model="searchQuery" placeholder="Name or email address"
                      @keyup.enter="filterData" />
                    <div class="input-group-append">
                      <button class="btn btn-primary" @click="filterData()">Search</button>
                    </div>
                  </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-2 mb-md-0">
                  <label class="ul-label">Status</label>
                  <select class="form-control" v-model="selectedFilter" @change="filterData">
                    <option value="1">Active only</option>
                    <option value="0">Inactive only</option>
                    <option value="">All statuses</option>
                  </select>
                </div>

                <div class="col-lg-4 col-md-6 col-12 mb-0">
                  <label class="ul-label ul-label--spacer">&nbsp;</label>
                  <div class="ul-filter__actions">
                    <button class="btn btn-light" @click="resetFilters">
                      <i class="fas fa-undo"></i> Reset
                    </button>
                    <LazyNuxtLink to="/usermanagement/add-user" class="btn btn-primary">
                      <i class="fas fa-plus"></i> Add user
                    </LazyNuxtLink>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- ── Table ───────────────────────────────────────────────── -->
          <div class="card ul-card">


            <div class="card-body table-responsive p-0">
              <div class="text-center py-4" v-if="loading">
                <Loader />
              </div>

              <table v-else class="table ul-table mb-0">
                <thead>
                  <tr>
                    <th class="ul-th-id">ID / Name</th>
                    <th>Email / Phone</th>
                    <th>Date &amp; Time</th>
                    <th>IP</th>
                    <th>Inviter</th>
                    <th class="text-right ul-th-bal">Balance</th>
                    <th class="text-right ul-th-loan">Loan</th>
                    <th class="text-right ul-th-ocn">Buying OCN</th>
                    <th class="text-right ul-th-trade">Running Trade</th>
                    <th class="text-right ul-th-profit">Trade Profit</th>
                    <th class="text-right ul-th-reward">Reward</th>
                    <th class="text-right ul-th-withdraw">Withdrawal</th>
                    <th class="text-center ul-th-status">Status</th>
                    <th class="text-center ul-th-act">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="item in productdata"
                    :key="item.id"
                    class="ul-row"
                    :class="item.status === 'Active' ? 'ul-row--on' : 'ul-row--off'"
                    title="Open user details"
                    @click="getDetails(item.id)"
                  >
                    <!-- ID / Name -->
                    <td>
                      <div class="ul-idcell">
                        <span
                          class="ul-dot"
                          :style="{ background: avatarColor(item.id) }"
                        >{{ initials(item.name) }}</span>
                        <div class="ul-idcell__text">
                          <div class="ul-line1 ul-mono">{{ padId(item.id) }}</div>
                          <div class="ul-line2">{{ item.name || "—" }}</div>
                        </div>
                      </div>
                    </td>

                    <!-- Email / Phone -->
                    <td>
                      <div class="ul-line1">{{ item.email || "—" }}</div>
                      <div class="ul-line2">{{ item.phone_number || "—" }}</div>
                    </td>

                    <!-- Date & Time -->
                    <td>
                      <div class="ul-line1">
                        <span class="ul-caption">Reg:</span>{{ fmtDate(item.created_at) }}
                      </div>
                      <div class="ul-line2">
                        <span class="ul-caption">Last Login:</span>{{ fmtDate(fin(item.id)?.lastlogin_datetime) }}
                      </div>
                    </td>

                    <!-- IP -->
                    <td>
                      <div class="ul-line1 ul-mono">
                        <span class="ul-caption">Reg IP:</span>{{ item.register_ip || "—" }}
                      </div>
                      <div class="ul-line2 ul-mono">
                        <span class="ul-caption">Login IP:</span>{{ item.lastlogin_ip || "—" }}
                      </div>
                    </td>

                    <!-- Inviter -->
                    <td>
                      <template v-if="item.referrer_name || item.referrer_email">
                        <div class="ul-line1">{{ item.referrer_name || "—" }}</div>
                        <div class="ul-line2">{{ item.referrer_email || "—" }}</div>
                      </template>
                      <template v-else>
                        <div class="ul-line1 text-muted">&mdash;</div>
                        <div class="ul-line2">&nbsp;</div>
                      </template>
                    </td>

                    <!-- Balance -->
                    <td class="text-right ul-cell ul-cell--bal">
                      <span v-if="fin(item.id)?.error" class="text-muted">&mdash;</span>
                      <span v-else-if="fin(item.id)" class="ul-fin ul-fin--balance">
                        {{ money(fin(item.id).total_airdrop) }}
                      </span>
                      <span v-else class="ul-fin-skel">&hellip;</span>
                    </td>

                    <!-- Loan -->
                    <td class="text-right ul-cell ul-cell--loan">
                      <span v-if="fin(item.id)?.error" class="text-muted">&mdash;</span>
                      <span v-else-if="fin(item.id)" class="ul-fin"
                        :class="toNum(fin(item.id).loan_balance) > 0 ? 'ul-fin--debt' : 'ul-fin--zero'">
                        {{ money(fin(item.id).loan_balance) }}
                      </span>
                      <span v-else class="ul-fin-skel">&hellip;</span>
                    </td>

                    <!-- Buying OCN -->
                    <td class="text-right ul-cell ul-cell--ocn">
                      <span v-if="fin(item.id)?.error" class="text-muted">&mdash;</span>
                      <span v-else-if="fin(item.id)" class="ul-fin ul-fin--zero">&mdash;</span>
                      <span v-else class="ul-fin-skel">&hellip;</span>
                    </td>

                    <!-- Running Trade -->
                    <td class="text-right ul-cell ul-cell--trade">
                      <span v-if="fin(item.id)?.error" class="text-muted">&mdash;</span>
                      <span v-else-if="fin(item.id)" class="ul-fin ul-fin--zero">&mdash;</span>
                      <span v-else class="ul-fin-skel">&hellip;</span>
                    </td>

                    <!-- Trade Profit -->
                    <td class="text-right ul-cell ul-cell--profit">
                      <span v-if="fin(item.id)?.error" class="text-muted">&mdash;</span>
                      <span v-else-if="fin(item.id)" class="ul-fin"
                        :class="toNum(fin(item.id).total_profit) > 0 ? 'ul-fin--gain' : 'ul-fin--zero'">
                        {{ money(fin(item.id).total_profit) }}
                      </span>
                      <span v-else class="ul-fin-skel">&hellip;</span>
                    </td>

                    <!-- Reward -->
                    <td class="text-right ul-cell ul-cell--reward">
                      <span v-if="fin(item.id)?.error" class="text-muted">&mdash;</span>
                      <template v-else-if="fin(item.id)">
                        <span class="ul-fin"
                          :class="toNum(fin(item.id).adj_type_sum) > 0 ? 'ul-fin--gain' : 'ul-fin--zero'">
                          {{ money(toNum(fin(item.id).adj_type_sum)) }}
                        </span>
                        <span class="ul-fin-unit">UIC</span>
                      </template>
                      <span v-else class="ul-fin-skel">&hellip;</span>
                    </td>

                    <!-- Withdrawal -->
                    <td class="text-right ul-cell ul-cell--withdraw">
                      <span v-if="fin(item.id)?.error" class="text-muted">&mdash;</span>
                      <span v-else-if="fin(item.id)" class="ul-fin"
                        :class="withdrawUsdt(fin(item.id)) > 0 ? 'ul-fin--out' : 'ul-fin--zero'">
                        {{ money(withdrawUsdt(fin(item.id))) }}
                      </span>
                      <span v-else class="ul-fin-skel">&hellip;</span>
                    </td>

                    <!-- Status -->
                    <td class="text-center">
                      <span class="badge ul-badge" :class="statusClass(item.status)">
                        {{ item.status || "—" }}
                      </span>
                    </td>

                    <!-- Action -->
                    <td class="text-center">
                                            <div class="btn-group ul-actions" @click.stop>
                        <button
                          class="btn btn-sm btn-outline-secondary"
                          title="Details"
                          @click.stop="getDetails(item.id)"
                        >
                          <i class="far fa-eye"></i>
                        </button>
                        <button
                          class="btn btn-sm btn-outline-primary"
                          title="Edit"
                          @click.stop="edit(item.id)"
                        >
                          <i class="fas fa-pen"></i>
                        </button>
                        <button
                          class="btn btn-sm btn-outline-info"
                          title="Change password"
                          @click.stop="changePass(item.id)"
                        >
                          <i class="fas fa-key"></i>
                        </button>
                        <button
                          v-if="item.status === 'Active'"
                          class="btn btn-sm btn-outline-danger"
                          title="Delete / Deactivate"
                          @click.stop="deactivate(item)"
                        >
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <tr v-if="productdata.length === 0">
                    <td colspan="14" class="text-center text-muted ul-empty">
                      <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                      No users found for the current search.
                    </td>
                  </tr>
                </tbody>
              </table>

              <div class="d-flex align-items-center justify-content-between ul-pager" v-if="totalPages > 1">
                <span class="text-muted">
                  Page {{ currentPage }} of {{ totalPages }}
                </span>
                <ul class="pagination pagination-sm mb-0">
                  <li class="page-item" :class="{ disabled: currentPage === 1 }">
                    <button class="page-link" :disabled="currentPage === 1" @click="fetchData(currentPage - 1)">Previous</button>
                  </li>
                  <li v-for="pageNumber in displayedPages" :key="pageNumber" class="page-item"
                    :class="{ active: pageNumber === currentPage }">
                    <button class="page-link" @click="fetchData(pageNumber)">
                      {{ pageNumber }}
                    </button>
                  </li>
                  <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                    <button class="page-link" :disabled="currentPage === totalPages" @click="fetchData(currentPage + 1)">Next</button>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- ── Details modal ──────────────────────────────────────────── -->
    <div class="modal fade ul-details" id="details" tabindex="-1" role="dialog" aria-labelledby="detailsTitle"
      aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
          <!-- Header -->
          <div class="modal-header ul-modal__head">
            <div class="ul-modal__ident">
              <span class="ul-avatar ul-avatar--lg" :class="details.status === 'Active' ? 'ul-avatar--on' : ''">
                {{ initials(details.name) }}
              </span>
              <div class="ul-modal__who">
                <div class="ul-modal__id">#{{ padId(details.user_id) }}</div>
                <h5 class="modal-title" id="detailsTitle">{{ details.name || "User details" }}</h5>
                <small class="ul-modal__sub">{{ details.email || "—" }}</small>
              </div>
            </div>

            <div class="ul-modal__right">
              <div class="ul-modal__bal">
                <span class="ul-modal__bal-label">Current Balance</span>
                <span class="ul-modal__bal-value">{{ money(details.total_airdrop) }}</span>
              </div>
              <div class="ul-modal__tags">
                <span class="badge ul-badge ul-badge--dark" v-if="details.rulename">{{ details.rulename }}</span>
                <span class="badge ul-badge" :class="statusClass(details.status)">{{ details.status || "—" }}</span>
              </div>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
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

          <div class="modal-body">
            <div class="text-center py-5" v-if="detailsLoading">
              <Loader />
            </div>

            <template v-else>
              <!-- ══════════════════ PROFILE ══════════════════ -->
              <div v-if="activeTab === 'profile'">
                <h6 class="ul-section">
                  <i class="fas fa-user"></i> Basic Information
                </h6>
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
                        <tr>
                          <td>Invite Link</td>
                          <td>
                            <template v-if="inviteLink">
                              <a :href="inviteLink" target="_blank" rel="noopener" class="ul-link">{{ inviteLink }}</a>
                              <button type="button" class="ul-copy" title="Copy invite link"
                                @click="copyText(inviteLink)">
                                <i class="far fa-copy"></i>
                              </button>
                            </template>
                            <template v-else>—</template>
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
                <h6 class="ul-section">
                  <i class="fas fa-user-friends"></i> Inviter Information
                </h6>
                <table class="table ul-kv mb-3">
                  <tbody>
                    <tr>
                      <td>User Name</td>
                      <td>{{ details.invite_user_1 || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Phone</td>
                      <td>{{ details.invite_user_2 || "—" }}</td>
                    </tr>
                    <tr>
                      <td>Email</td>
                      <td>{{ details.invite_user_3 || "—" }}</td>
                    </tr>
                  </tbody>
                </table>

                <!-- Date & Time -->
                <h6 class="ul-section">
                  <i class="fas fa-clock"></i> Date &amp; Time
                </h6>
                <table class="table ul-kv mb-3">
                  <tbody>
                    <tr>
                      <td>Registration</td>
                      <td>{{ fmtDate(details.created_at) }}</td>
                    </tr>
                    <tr>
                      <td>Last Login</td>
                      <td>{{ fmtDate(details.lastlogin_datetime) }}</td>
                    </tr>
                    <tr>
                      <td>Last Updated</td>
                      <td>{{ fmtDate(details.updated_at) }}</td>
                    </tr>
                  </tbody>
                </table>

                <!-- IP -->
                <h6 class="ul-section">
                  <i class="fas fa-network-wired"></i> IP Information
                </h6>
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
                <h6 class="ul-section">
                  <i class="fas fa-id-card"></i> KYC Information
                </h6>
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
                <h6 class="ul-section">
                  <i class="fas fa-hand-holding-usd"></i> Deposit Summary
                </h6>
                <div class="row">
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Total Deposit</div>
                      <div class="ul-tilebox__value ul-fin--gain">{{ details.total_success_deposit || "$0.00" }}</div>
                      <div class="ul-tilebox__unit">USDT</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Current Balance</div>
                      <div class="ul-tilebox__value">{{ money(details.total_airdrop) }}</div>
                      <div class="ul-tilebox__unit">USD</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Wallet Balance</div>
                      <div class="ul-tilebox__value">{{ money(details.wallet_balance) }}</div>
                      <div class="ul-tilebox__unit">stored</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">USDT Balance</div>
                      <div class="ul-tilebox__value">{{ money(details.usdt_amount) }}</div>
                      <div class="ul-tilebox__unit">USDT</div>
                    </div>
                  </div>
                </div>
                <p class="text-muted ul-note">Deposit history is in the deposit management page.</p>
              </div>

              <!-- ══════════════════ LOAN ══════════════════ -->
              <div v-else-if="activeTab === 'loan'">
                <h6 class="ul-section">
                  <i class="fas fa-file-signature"></i> Loan Summary
                </h6>
                <div class="row">
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox ul-tilebox--loan">
                      <div class="ul-tilebox__label">Outstanding Loan</div>
                      <div class="ul-tilebox__value ul-fin--out">{{ money(details.loan_balance) }}</div>
                      <div class="ul-tilebox__unit">USDT</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Approved</div>
                      <div class="ul-tilebox__value">{{ money(details.loan_approved) }}</div>
                      <div class="ul-tilebox__unit">USDT</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Repaid</div>
                      <div class="ul-tilebox__value ul-fin--gain">{{ money(details.loan_returned) }}</div>
                      <div class="ul-tilebox__unit">USDT</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Awaiting Review</div>
                      <div class="ul-tilebox__value">{{ details.loan_pending_count || 0 }}</div>
                      <div class="ul-tilebox__unit">{{ money(details.loan_pending_amount) }} USDT</div>
                    </div>
                  </div>
                </div>
                <p class="text-muted ul-note">
                  {{ details.loan_request_count || 0 }} loan request(s) in total &middot;
                  {{ details.loan_rejected_count || 0 }} rejected &middot;
                  balance = approved &minus; repaid
                </p>
              </div>

              <!-- ══════════════════ TRADE ══════════════════ -->
              <div v-else-if="activeTab === 'trade'">
                <h6 class="ul-section">
                  <i class="fas fa-chart-line"></i> Trade Summary
                </h6>
                <div class="row">
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Trade Profit</div>
                      <div class="ul-tilebox__value ul-fin--gain">{{ details.total_profit || "$0.00" }}</div>
                      <div class="ul-tilebox__unit">USD</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Buying OCN</div>
                      <div class="ul-tilebox__value">&mdash;</div>
                      <div class="ul-tilebox__unit">not in API</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Running Trade</div>
                      <div class="ul-tilebox__value">&mdash;</div>
                      <div class="ul-tilebox__unit">not in API</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Mining Machine Expense</div>
                      <div class="ul-tilebox__value ul-fin--out">{{ details.total_expense || "$0.00" }}</div>
                      <div class="ul-tilebox__unit">USD</div>
                    </div>
                  </div>
                </div>
                <p class="text-muted ul-note">
                  The current API does not return open trade or OCN buy records for this user.
                </p>
              </div>

              <!-- ══════════════════ REWARD ══════════════════ -->
              <div v-else-if="activeTab === 'reward'">
                <h6 class="ul-section">
                  <i class="fas fa-gift"></i> Reward Summary
                </h6>
                <div class="row">
                  <div class="col-6 col-lg-4 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Register Bonus</div>
                      <div class="ul-tilebox__value ul-fin--gain">{{ details.register_bonus || "$0.00" }}</div>
                      <div class="ul-tilebox__unit">USD</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-4 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Reward UIC (+)</div>
                      <div class="ul-tilebox__value ul-fin--gain">{{ details.adj_type_sum || "UIC: 0.00" }}</div>
                      <div class="ul-tilebox__unit">manual reward</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-4 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Reward UIC (&minus;)</div>
                      <div class="ul-tilebox__value ul-fin--out">{{ details.adj_type_minus || "UIC: 0.00" }}</div>
                      <div class="ul-tilebox__unit">manual deduction</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ══════════════════ COMMISSION ══════════════════ -->
              <div v-else-if="activeTab === 'commission'">
                <h6 class="ul-section">
                  <i class="fas fa-sitemap"></i> Commission Summary
                </h6>
                <div class="row">
                  <div class="col-6 col-lg-4 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Total Commission</div>
                      <div class="ul-tilebox__value">{{ details.total_commission || "$0.00" }}</div>
                      <div class="ul-tilebox__unit">USD</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ══════════════════ OCN ══════════════════ -->
              <div v-else-if="activeTab === 'ocn'">
                <h6 class="ul-section">
                  <i class="fas fa-coins"></i> OCN / UIC Summary
                </h6>
                <div class="row">
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">UIC Balance</div>
                      <div class="ul-tilebox__value">{{ money(details.uic_amount) }}</div>
                      <div class="ul-tilebox__unit">UIC</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Wallet Balance</div>
                      <div class="ul-tilebox__value">{{ money(details.wallet_balance) }}</div>
                      <div class="ul-tilebox__unit">stored</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">USDT Balance</div>
                      <div class="ul-tilebox__value">{{ money(details.usdt_amount) }}</div>
                      <div class="ul-tilebox__unit">USDT</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-3 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Mining Expense</div>
                      <div class="ul-tilebox__value">{{ details.total_expense || "$0.00" }}</div>
                      <div class="ul-tilebox__unit">USD</div>
                    </div>
                  </div>
                </div>

                <div class="ul-market mb-3">
                  <span><b>Max supply:</b> {{ details.maximum_supply }} UIC</span>
                  <span><b>Total supply:</b> {{ details.total_supply }} UIC</span>
                  <span><b>Circulating:</b> {{ details.circulatingSupply }} UIC</span>
                  <span><b>Market cap:</b> {{ details.marketCap }}</span>
                  <span><b>Price:</b> {{ details.currentPrice_top }} USDT</span>
                </div>

                <h6 class="ul-section">
                  <i class="fas fa-exchange-alt"></i> Swap Transaction History
                </h6>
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
                        <td colspan="4" class="text-center text-muted ul-empty">
                          No swap transactions yet.
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- ══════════════════ WITHDRAWAL ══════════════════ -->
              <div v-else-if="activeTab === 'withdrawal'">
                <h6 class="ul-section">
                  <i class="fas fa-money-bill-wave"></i> Withdrawal Summary
                </h6>
                <div class="row">
                  <div class="col-6 col-lg-4 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Withdrawal (USDT)</div>
                      <div class="ul-tilebox__value ul-fin--out">
                        {{ money(withdrawUsdt(details)) }}
                      </div>
                      <div class="ul-tilebox__unit">USDT</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-4 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">Withdrawal (UIC)</div>
                      <div class="ul-tilebox__value">{{ money(withdrawUic(details)) }}</div>
                      <div class="ul-tilebox__unit">UIC</div>
                    </div>
                  </div>
                  <div class="col-6 col-lg-4 mb-3">
                    <div class="ul-tilebox">
                      <div class="ul-tilebox__label">API Value</div>
                      <div class="ul-tilebox__value ul-tilebox__value--sm">
                        {{ details.total_success_withdraw || "—" }}
                      </div>
                      <div class="ul-tilebox__unit">raw</div>
                    </div>
                  </div>
                </div>
                <p class="text-muted ul-note">Withdrawal history is in the withdrawal management page.</p>
              </div>
            </template>
          </div>

          <div class="modal-footer ul-modal__foot">
            <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-warning" :disabled="!details.user_id" @click="edit(details.user_id)">
              <i class="fas fa-pen"></i> Edit
            </button>
            <button type="button" class="btn btn-info" :disabled="!details.user_id"
              @click="changePass(details.user_id)">
              <i class="fas fa-key"></i> Change password
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- KYC lightbox -->
    <div v-if="kycPreview" class="ul-lightbox" @click="kycPreview = ''">
      <button type="button" class="ul-lightbox__close" @click.stop="kycPreview = ''">&times;</button>
      <img :src="kycPreview" alt="KYC document preview" @click.stop />
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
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
const inactiveCount = ref(0);
const productdata = ref([]);

const searchQuery = ref("");
const selectedFilter = ref("1");

// ── Details modal ────────────────────────────────────────────────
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

// Stable colour per user id — keeps the table colourful without
// changing the meaning of any value.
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
    queueFinancials(productdata.value);
  } catch (error) {
    console.error("Error loading users:", error);
  } finally {
    loading.value = false;
  }
};

onMounted(() => fetchData(currentPage.value));

const filterData = () => fetchData(1);

const resetFilters = () => {
  searchQuery.value = "";
  selectedFilter.value = "1";
  fetchData(1);
};

// ── Details modal ────────────────────────────────────────────────
const getDetails = async (id) => {
  $("#details").modal("show");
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
  try { $("#details").modal("hide"); } catch (e) { }
  router.push({ path: "/usermanagement/useredit", query: { parameter: id } });
};

const changePass = (id) => {
  if (!id) return;
  try { $("#details").modal("hide"); } catch (e) { }
  router.push({ path: "/usermanagement/changePassword", query: { parameter: id } });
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
    fetchData(currentPage.value);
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
/* ══════════════════════════════════════════════════════════════
   USER LIST — dense 14-column table + tabbed details modal.
   Everything is 13px; hierarchy comes from weight, colour and
   spacing. Bare selectors are intentional: they carry the scope
   attribute, so they also apply after jQuery moves the modal to
   <body>.
   ══════════════════════════════════════════════════════════════ */
.small,
small,
.form-control,
.input-group-text,
.btn,
.breadcrumb-item,
.page-link,
.badge,
.table th,
.table td,
.modal-body,
.modal-footer,
.modal-title {
  font-size: 13px;
}

.userlist {
  font-size: 13px;
  color: #212529;
  line-height: 1.45;
}

.ul-details {
  font-size: 13px;
}

.ul-mono {
  font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
  font-variant-numeric: tabular-nums;
}

/* ── Page shell ──────────────────────────────────────────────── */
.userlist .content-wrapper {
  background: #f4f6f9;
  box-shadow: inset 0 3px 0 #0d6efd;
}

.userlist .content-header {
  background: #fff;
  border-bottom: 1px solid #e4e7eb;
  padding: 9px 1rem;
  margin-bottom: 10px;
}

.userlist .content-header .row>[class*="col-"] {
  padding-top: 0;
  padding-bottom: 0;
}

.userlist .content-header h1 {
  display: flex;
  align-items: center;
  font-size: 15px;
  font-weight: 700;
  letter-spacing: 0.01em;
  color: #111827;
}

.ul-head__bar {
  display: inline-block;
  width: 4px;
  height: 15px;
  margin-right: 9px;
  border-radius: 2px;
  background: #0d6efd;
}

.userlist .breadcrumb {
  background: transparent;
  font-size: 13px;
}

.userlist .breadcrumb-item.active {
  color: #6b7280;
}

.userlist .content .row>[class*="col-"] {
  padding-top: 0;
  padding-bottom: 8px;
}

/* ── Cards ───────────────────────────────────────────────────── */
.ul-card {
  border: 1px solid #e4e7eb;
  border-radius: 6px;
  box-shadow: none;
  margin-bottom: 10px;
}

.userlist .container-fluid>.ul-card:last-child {
  margin-bottom: 0;
}

.ul-card__head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 4px 10px;
  padding: 0.55rem 0.9rem;
  background: #fff;
  border-bottom: 1px solid #eef0f3;
}

.ul-card__head .card-title {
  display: flex;
  align-items: center;
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: #374151;
}

.ul-card__ico {
  color: #0d6efd;
  margin-right: 7px;
}

.ul-card__head .badge {
  font-size: 13px;
  padding: 0.3em 0.6em;
  border-radius: 4px;
}

/* ── Filter bar ──────────────────────────────────────────────── */
.ul-filter {
  padding: 0.75rem 0.9rem;
}

.ul-label {
  display: block;
  margin-bottom: 4px;
  font-size: 13px;
  font-weight: 600;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.ul-label--spacer {
  visibility: hidden;
}

.ul-filter__actions {
  display: flex;
  gap: 0.5rem;
}

.ul-filter__actions .btn {
  flex: 1;
  white-space: nowrap;
}

.userlist .ul-filter .form-control {
  border-color: #d7dce3;
  border-radius: 0.25rem;
}

.userlist .ul-filter .input-group-text {
  background: #f8fafc;
  border-color: #d7dce3;
  color: #9aa3b2;
}

.userlist .ul-filter .btn-primary {
  font-weight: 600;
}

/* ── Table ───────────────────────────────────────────────────── */
.ul-table {
  border-collapse: separate;
  border-spacing: 0;
  min-width: 1760px;
}

.ul-table thead th {
  background: #1f2937;
  color: #e5e7eb;
  font-size: 13px;
  font-weight: 400;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  white-space: nowrap;
  padding: 10px;
  border-bottom: 0;
  border-top: 0;
  vertical-align: middle;
}

.ul-table thead th.text-right {
  text-align: right;
}

.ul-table thead th:first-child {
  border-top-left-radius: 5px;
}

.ul-table thead th:last-child {
  border-top-right-radius: 5px;
}

.ul-table tbody td {
  padding: 10px;
  border-color: #f1f3f5;
  vertical-align: middle;
  color: #212529;
  line-height: 1.4;
}

.ul-table tbody td ul,
.ul-table tbody td li {
  margin: 0;
}

.ul-table tbody tr:last-child td {
  border-bottom: 0;
}

.userlist .ul-table.table tbody tr:hover {
  background-color: #f3f8ff;
}

.ul-th-id {
  width: 110px;
}

.ul-th-status {
  width: 96px;
}

.ul-th-act {
  width: 150px;
}

.ul-line1 {
  color: #111827;
  font-weight: 400;
  word-break: break-word;
}

.ul-line2 {
  color: #6b7280;
  font-weight: 400;
  margin-top: 2px;
  word-break: break-word;
}

.ul-caption {
  color: #9aa3af;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  margin-right: 4px;
}

.ul-empty {
  padding: 2rem 1rem !important;
  color: #9aa3b2 !important;
}

/* ── Financial figures ───────────────────────────────────────── */
.ul-fin {
  font-weight: 600;
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
}

.ul-fin--balance {
  color: #111827;
}

.ul-fin--gain {
  color: #198754;
}

.ul-fin--out,
.ul-fin--debt {
  color: #dc3545;
}

.ul-fin--zero {
  color: #9aa3af;
  font-weight: 400;
}

.ul-fin-unit {
  margin-left: 3px;
  font-size: 13px;
  color: #9aa3af;
}

.ul-fin-skel {
  color: #c0c6cf;
  animation: ul-pulse 1.1s ease-in-out infinite;
}
@keyframes ul-pulse {
  0%, 100% { opacity: 0.35; }
  50% { opacity: 1; }
}

/* ── Colourful, interactive table ────────────────────────────── */
/* Accent stripe above each column group in the dark header */
.ul-table thead th.ul-th-bal,
.ul-table thead th.ul-th-loan,
.ul-table thead th.ul-th-ocn,
.ul-table thead th.ul-th-trade,
.ul-table thead th.ul-th-profit,
.ul-table thead th.ul-th-reward,
.ul-table thead th.ul-th-withdraw {
  box-shadow: inset 0 3px 0 rgba(255, 255, 255, 0.18);
}
.ul-table thead th.ul-th-bal {
  box-shadow: inset 0 3px 0 #3fb68b;
  color: #b7f0d8;
}
.ul-table thead th.ul-th-loan {
  box-shadow: inset 0 3px 0 #ef7f8f;
  color: #fbd5da;
}
.ul-table thead th.ul-th-ocn {
  box-shadow: inset 0 3px 0 #e0b03c;
  color: #fdecc3;
}
.ul-table thead th.ul-th-trade {
  box-shadow: inset 0 3px 0 #5fa8e8;
  color: #cfe6fb;
}
.ul-table thead th.ul-th-profit {
  box-shadow: inset 0 3px 0 #4cc38a;
  color: #c8f2de;
}
.ul-table thead th.ul-th-reward {
  box-shadow: inset 0 3px 0 #b98bea;
  color: #e8ddfa;
}
.ul-table thead th.ul-th-withdraw {
  box-shadow: inset 0 3px 0 #f0805a;
  color: #fbdccd;
}

/* Soft tinted finance cells */
.ul-table tbody td.ul-cell {
  background: #fbfcfd;
  border-left: 1px solid #f1f3f5;
}
.ul-table tbody td.ul-cell--bal { background: #f4fbf7; }
.ul-table tbody td.ul-cell--loan { background: #fdf5f6; }
.ul-table tbody td.ul-cell--ocn { background: #fdf9ef; }
.ul-table tbody td.ul-cell--trade { background: #f4f9fe; }
.ul-table tbody td.ul-cell--profit { background: #f3fbf7; }
.ul-table tbody td.ul-cell--reward { background: #f9f5fd; }
.ul-table tbody td.ul-cell--withdraw { background: #fdf6f2; }

/* Identity cell with a coloured avatar */
.ul-idcell {
  display: flex;
  align-items: center;
  gap: 8px;
}
.ul-idcell__text {
  min-width: 0;
}
.ul-dot {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex: 0 0 26px;
  width: 26px;
  height: 26px;
  border-radius: 50%;
  color: #fff;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.02em;
  box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.25);
}

/* Interactive rows */
.userlist .ul-table tbody tr.ul-row {
  cursor: pointer;
  transition: background-color 0.12s ease, box-shadow 0.12s ease;
}
.userlist .ul-table tbody tr.ul-row > td:first-child {
  box-shadow: inset 3px 0 0 transparent;
  transition: box-shadow 0.12s ease;
}
.userlist .ul-table tbody tr.ul-row--on > td:first-child {
  box-shadow: inset 3px 0 0 #198754;
}
.userlist .ul-table tbody tr.ul-row--off > td:first-child {
  box-shadow: inset 3px 0 0 #dc3545;
}
.userlist .ul-table tbody tr.ul-row:hover > td {
  background-color: #eaf3ff !important;
}
.userlist .ul-table tbody tr.ul-row:hover > td:first-child {
  box-shadow: inset 4px 0 0 #0d6efd;
}
.userlist .ul-table tbody tr.ul-row:active > td {
  background-color: #dbe9ff !important;
}

/* Coloured action buttons on hover */
.ul-actions .btn-outline-secondary:hover {
  color: #fff;
  background-color: #4b5563;
  border-color: #4b5563;
}
.ul-actions .btn-outline-primary:hover {
  color: #fff;
  background-color: #0d6efd;
  border-color: #0d6efd;
}
.ul-actions .btn-outline-info:hover {
  color: #fff;
  background-color: #17a2b8;
  border-color: #17a2b8;
}
.ul-actions .btn-outline-danger:hover {
  color: #fff;
  background-color: #dc3545;
  border-color: #dc3545;
}

/* ── Badges ──────────────────────────────────────────────────── */
.ul-badge {
  font-size: 13px;
  font-weight: 400;
  padding: 0.32em 0.7em;
  border-radius: 4px;
  min-width: 70px;
  display: inline-block;
  text-align: center;
}

.ul-badge--ok {
  background: #d1f2dd;
  color: #146c43;
}

.ul-badge--off {
  background: #fbdde1;
  color: #b02a37;
}

.ul-badge--warn {
  background: #fdecc8;
  color: #997404;
}

.ul-badge--muted {
  background: #e9ecef;
  color: #495057;
}

.ul-badge--dark {
  background: #343a40;
  color: #fff;
  min-width: 0;
}

/* ── Avatars ─────────────────────────────────────────────────── */
.ul-avatar {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  flex: 0 0 34px;
  border-radius: 50%;
  background: #eef1f5;
  border: 1px solid #e0e5ec;
  color: #6b7280;
  font-size: 13px;
  font-weight: 400;
}

.ul-avatar--on {
  background: #198754;
  border-color: #198754;
  color: #fff;
}

.ul-avatar--lg {
  width: 46px;
  height: 46px;
  flex: 0 0 46px;
  font-size: 13px;
  border: 2px solid rgba(255, 255, 255, 0.35);
}

/* ── Row actions ─────────────────────────────────────────────── */
.ul-actions .btn {
  padding: 0.25rem 0.5rem;
  border-color: #e4e7eb;
  color: #6b7280;
}

.ul-actions .btn:hover {
  transform: translateY(-1px);
}

.ul-actions .btn-outline-primary {
  color: #0d6efd;
  border-color: #b6d0ff;
}

.ul-actions .btn-outline-info {
  color: #17a2b8;
  border-color: #a5dce6;
}

.ul-actions .btn-outline-danger {
  color: #dc3545;
  border-color: #f3b6bd;
}

.ul-actions .btn-outline-secondary {
  color: #4b5563;
  border-color: #d7dce3;
}

/* ── Pager ───────────────────────────────────────────────────── */
.ul-pager {
  padding: 0.5rem 0.9rem;
  border-top: 1px solid #eef0f3;
  background: #fcfcfd;
}

.ul-pager .pagination .page-link {
  min-width: 32px;
  text-align: center;
  font-size: 13px;
  font-weight: 500;
  padding: 0.3rem 0.65rem;
  color: #4b5563;
  border-color: #e4e7eb;
  cursor: pointer;
}

.ul-pager .pagination .page-item.disabled .page-link {
  color: #c0c6cf;
  background: #fff;
}

.ul-pager .pagination .page-item.active .page-link {
  background: #0d6efd;
  border-color: #0d6efd;
  color: #fff;
}

.ul-pager .pagination .page-item:not(.disabled) .page-link:hover {
  background: #eef6ff;
  color: #0d6efd;
  border-color: #b6d0ff;
}

/* ══════════════════════════════════════════════════════════════
   MODAL
   ══════════════════════════════════════════════════════════════ */
.ul-details .modal-dialog {
  max-height: calc(100vh - 2rem);
}

.ul-details .modal-content {
  border: 0;
  border-radius: 8px;
  overflow: hidden;
  max-height: calc(100vh - 2rem);
}

.ul-details .modal-header {
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 8px 12px;
  padding: 0.85rem 1.1rem;
  background: #1f2937;
  border-bottom: 0;
  color: #fff;
}

.ul-modal__ident {
  display: flex;
  align-items: center;
  min-width: 0;
}

.ul-modal__who {
  min-width: 0;
  margin-left: 12px;
}

.ul-modal__id {
  font-size: 13px;
  font-weight: 400;
  color: #9ca3af;
  letter-spacing: 0.04em;
}

.ul-details .modal-header .modal-title {
  font-size: 13px;
  font-weight: 400;
  color: #fff;
  line-height: 1.25;
  word-break: break-word;
}

.ul-modal__sub {
  display: block;
  color: #9ca3af !important;
  font-size: 13px;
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
  flex-direction: column;
  align-items: flex-end;
  padding: 4px 12px;
  border-radius: 6px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.14);
}

.ul-modal__bal-label {
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: #9ca3af;
}

.ul-modal__bal-value {
  font-size: 13px;
  font-weight: 400;
  color: #6ee7a0;
  line-height: 1.25;
  font-variant-numeric: tabular-nums;
}

.ul-modal__tags {
  display: flex;
  gap: 6px;
}

.ul-details .modal-header .close {
  color: #fff;
  text-shadow: none;
  opacity: 0.7;
  margin-left: 0;
  padding: 0 0 0 6px;
}

.ul-details .modal-header .close:hover {
  opacity: 1;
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
  font-weight: 400;
  cursor: pointer;
  white-space: nowrap;
}

.ul-tab i {
  font-size: 12px;
  color: #9aa3af;
}

.ul-tab:hover {
  color: #0d6efd;
}

.ul-tab.active {
  color: #0d6efd;
  border-bottom-color: #0d6efd;
}

.ul-tab.active i {
  color: #0d6efd;
}

.ul-details .modal-body {
  padding: 1rem 1.15rem;
  background: #fff;
  overflow-y: auto;
}

.ul-details .modal-footer {
  padding: 0.6rem 1rem;
  background: #f8fafc;
  border-top: 1px solid #eef0f3;
}

.ul-details .modal-body .row>[class*="col-"] {
  padding-top: 0;
  padding-bottom: 0;
}

.ul-section {
  display: flex;
  align-items: center;
  margin: 1.2rem 0 0.6rem;
  padding: 0 0 0.4rem;
  border-bottom: 2px solid #eef0f3;
  font-size: 13px;
  font-weight: 400;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #374151;
}

.ul-section:first-child {
  margin-top: 0;
}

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
  font-size: 13px;
}

.ul-note {
  font-size: 13px;
  margin-bottom: 0.9rem;
}

.ul-meta {
  font-size: 13px;
  color: #9aa3af;
}

/* Tiles */
.ul-tilebox {
  border: 1px solid #e4e7eb;
  border-radius: 6px;
  padding: 0.65rem 0.75rem;
  height: 100%;
  background: #f8fafc;
}

.ul-tilebox--loan {
  background: #fff5f5;
  border-color: #f5c6cb;
}

.ul-tilebox__label {
  font-size: 13px;
  font-weight: 400;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  color: #6b7280;
}

.ul-tilebox__value {
  font-size: 13px;
  font-weight: 400;
  line-height: 1.3;
  word-break: break-word;
  color: #111827;
  font-variant-numeric: tabular-nums;
}

.ul-tilebox__value--sm {
  font-size: 13px;
  font-weight: 600;
}

.ul-tilebox__unit {
  font-size: 13px;
  color: #9aa3b2;
}

/* Key/value tables */
.ul-kv {
  border-color: #eef0f3;
  margin-bottom: 0;
}

.ul-kv td {
  padding: 0.45rem 0.55rem;
  border-color: #f1f3f5;
  font-size: 13px;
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

.ul-break {
  word-break: break-all;
}

.ul-link {
  color: #0d6efd;
  word-break: break-all;
}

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

.ul-copy:hover {
  color: #0d6efd;
}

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

.ul-kyc__title {
  font-size: 13px;
  font-weight: 400;
  color: #374151;
}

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
  font-size: 13px;
  padding: 0.35rem 0;
}

.ul-kyc__empty i {
  font-size: 16px;
}

/* Mini table (swap history) */
.ul-table--mini {
  min-width: 0;
  border: 1px solid #e4e7eb;
  border-radius: 6px;
  overflow: hidden;
}

.ul-table--mini thead th {
  padding: 8px 10px;
  font-size: 13px;
  border-radius: 0 !important;
}

.ul-table--mini tbody td {
  padding: 8px 10px;
  font-size: 13px;
}

/* Market strip */
.ul-market {
  display: flex;
  flex-wrap: wrap;
  gap: 0.3rem 1.25rem;
  justify-content: center;
  background: #1f2937;
  border-radius: 6px;
  padding: 0.6rem 0.85rem;
  font-size: 13px;
  color: #d1d5db;
}

.ul-market b {
  color: #9ca3af;
  font-weight: 400;
}

/* Modal-only: keep financial figures non-bold */
.ul-details .ul-fin {
  font-weight: 400;
}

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

/* Mobile: keep the modal readable */
@media (max-width: 767.98px) {
  .ul-modal__right {
    width: 100%;
    justify-content: flex-start;
  }

  .ul-modal__bal {
    align-items: flex-start;
  }

  .ul-tabs {
    flex-wrap: nowrap;
    overflow-x: auto;
    padding: 0 0.5rem;
  }

  .ul-kv td:first-child {
    width: 42%;
    white-space: normal;
  }
}
</style>
