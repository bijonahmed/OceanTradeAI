<template>
	<div>
		<nav class="main-header navbar navbar-expand navbar-white navbar-light">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
				</li>
				<li class="nav-item d-none d-sm-inline-block">
					<LazyNuxtLink to="/admin/dashboard" class="nav-link">{{ $t('common.dashboard') }}</LazyNuxtLink>
				</li>
				
			</ul>

			<ul class="navbar-nav ml-auto">

				<li class="nav-item">
					<a class="nav-link" data-widget="navbar-search" href="#" role="button">
						<i class="fas fa-search"></i>
					</a>
					<div class="navbar-search-block">
						<form class="form-inline">
							<div class="input-group input-group-sm">
								<input class="form-control form-control-navbar" type="search" :placeholder="$t('header.search')"
									:aria-label="$t('header.search')">
								<div class="input-group-append">
									<button class="btn btn-navbar" type="submit">
										<i class="fas fa-search"></i>
									</button>
									<button class="btn btn-navbar" type="button" data-widget="navbar-search">
										<i class="fas fa-times"></i>
									</button>
								</div>
							</div>
						</form>
					</div>
				</li>

				<!-- Language selector -->
				<li class="nav-item dropdown" style="position: relative;">
					<a class="nav-link dropdown-toggle" href="#" role="button" @click.prevent="toggleLang">
						<span>{{ currentFlag }} {{ currentName }}</span>
					</a>
					<ul class="dropdown-menu dropdown-menu-right" :class="{ show: langOpen }" v-show="langOpen">
						<li v-for="lang in languages" :key="lang.code">
							<a class="dropdown-item" href="#" @click.prevent="selectLang(lang.code)">
								{{ lang.flag }} {{ lang.name }}
							</a>
						</li>
					</ul>
				</li>

				<li class="nav-item">
					<a class="nav-link" data-widget="fullscreen" href="#" role="button">
						<i class="fas fa-expand-arrows-alt"></i>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="#" role="button" @click="logoutModal">
						<i class="fas fa-sign-out-alt" style="color:red; font-weight: 18px;;"></i>
					</a>
				</li>

			</ul>
		</nav>
	<!-- Modal HTML -->
	<div id="myModal" class="modal fade" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">{{ $t('header.logout') }}</h5>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
				<div class="modal-body">
					<p>{{ $t('header.logoutConfirm') }}</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">{{ $t('common.no') }}</button>
					<button type="button" class="btn btn-danger" @click="logout">{{ $t('common.yes') }}</button>
				</div>
			</div>
		</div>
	</div>
	</div>

</template>

<script setup>
import { useUserStore } from '~~/stores/user'
import { storeToRefs } from 'pinia';
import { useCartStore } from '~~/stores/cart';
const userStore = useUserStore();
const { isLoggedIn } = storeToRefs(userStore)
const cartStore = useCartStore()

const { locale, setLocale } = useI18n();

const languages = [
	{ code: 'en', flag: '🇺🇸', name: 'English' },
	{ code: 'zh', flag: '🇨🇳', name: '中文' },
	{ code: 'bn', flag: '🇧🇩', name: 'বাংলা' },
];

const langOpen = ref(false);

const toggleLang = () => {
	langOpen.value = !langOpen.value;
};

const selectLang = (code) => {
	setLocale(code);
	langOpen.value = false;
};

const currentFlag = computed(() => languages.find(l => l.code === locale.value)?.flag || '🇺🇸');
const currentName = computed(() => languages.find(l => l.code === locale.value)?.name || 'English');

const closeLang = (e) => {
	// close when clicking outside
};

if (process.client) {
	onMounted(() => {
		document.addEventListener('click', (e) => {
			// simple: close if target not inside dropdown
		});
	});
}

const userRoleIsAdmin = computed(() => userStore.role_id === 1);
const userStatusIsAdmin = computed(() => userStore.status === 1);

computed(async () => {
	try {
		await userStore.getUser()
	} catch (error) { }
})


const logoutModal = () => {
	$("#myModal").modal('show');
}
//const login = async () => 

const logout = async () => {
	const router = useRouter(); // Get the router object

	try {
		$("#myModal").modal('hide');
	} catch (error) { }

	try {
		await userStore.logout();
	} catch (error) {
		console.error(error);
	}

	// Always clear the local session and go to the login page,
	// even when the API call failed because the token expired.
	if (process.client) {
		localStorage.removeItem('token');
		localStorage.removeItem('userrole');
	}
	userStore.resetState();
	await router.push('/');
};
</script>
