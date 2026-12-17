import { createRouter, createWebHistory } from 'vue-router';
import AdminLayout from '../layouts/AdminLayout.vue';
import CustomerLayout from '../layouts/CustomerLayout.vue';
import Home from '../views/storefront/Home.vue';
import Catalog from '../views/storefront/Catalog.vue';
import ProductDetail from '../views/storefront/ProductDetail.vue';
import Cart from '../views/storefront/Cart.vue';
import Checkout from '../views/storefront/Checkout.vue';
import MyAccount from '../views/storefront/MyAccount.vue';
import AboutUs from '../views/storefront/AboutUs.vue';
import ContactUs from '../views/storefront/ContactUs.vue';
import PrivacyPolicy from '../views/storefront/PrivacyPolicy.vue';
import TermsConditions from '../views/storefront/TermsConditions.vue';
import RefundPolicy from '../views/storefront/RefundPolicy.vue';
import ShippingPolicy from '../views/storefront/ShippingPolicy.vue';
import FAQ from '../views/storefront/FAQ.vue';
import SignIn from '../views/storefront/SignIn.vue';
import NotFound from '../views/storefront/NotFound.vue';
import { setSeo, buildCanonicalUrl } from '../composables/useSeo';
import Dashboard from '../views/admin/Dashboard.vue';
import CategoryList from '../views/admin/CategoryList.vue';
import TagList from '../views/admin/TagList.vue';
import ColorList from '../views/admin/ColorList.vue';
import SizeMasterList from '../views/admin/SizeMasterList.vue';
import ProductList from '../views/admin/ProductList.vue';
import ProductForm from '../views/admin/ProductForm.vue';
import InwardList from '../views/admin/InwardList.vue';
import InwardForm from '../views/admin/InwardForm.vue';
import InventoryList from '../views/admin/InventoryList.vue';
import PurchaseOrderList from '../views/admin/PurchaseOrderList.vue';
import PurchaseOrderForm from '../views/admin/PurchaseOrderForm.vue';
import CustomerList from '../views/admin/CustomerList.vue';
import CustomerProfile from '../views/admin/CustomerProfile.vue';
import OrderList from '../views/admin/OrderList.vue';
import OrderDetail from '../views/admin/OrderDetail.vue';
import CouponList from '../views/admin/CouponList.vue';
import CouponForm from '../views/admin/CouponForm.vue';
import ReturnList from '../views/admin/ReturnList.vue';
import ReturnDetail from '../views/admin/ReturnDetail.vue';
import ReportDashboard from '../views/admin/ReportDashboard.vue';
import SalesStatementReport from '../views/admin/reports/SalesStatementReport.vue';
import PaymentsReport from '../views/admin/reports/PaymentsReport.vue';
import SettlementsReport from '../views/admin/reports/SettlementsReport.vue';
import BlogPostList from '../views/admin/BlogPostList.vue';
import BlogPostForm from '../views/admin/BlogPostForm.vue';
import UserList from '../views/admin/UserList.vue';
import UserForm from '../views/admin/UserForm.vue';
import RoleList from '../views/admin/RoleList.vue';
import RoleForm from '../views/admin/RoleForm.vue';
import SettingDashboard from '../views/admin/SettingDashboard.vue';
import AuditLogList from '../views/admin/AuditLogList.vue';
import InstagramReelList from '../views/admin/InstagramReelList.vue';
import ReviewList from '../views/admin/ReviewList.vue';
import CourierList from '../views/admin/CourierList.vue';
import BundleOfferBuilder from '../views/storefront/BundleOfferBuilder.vue';
import BundleOfferList from '../views/admin/promotions/BundleOfferList.vue';
import BundleOfferForm from '../views/admin/promotions/BundleOfferForm.vue';
import PromotionHistory from '../views/admin/promotions/PromotionHistory.vue';
import CampaignReports from '../views/admin/promotions/CampaignReports.vue';
import { useAuthStore } from '../stores/auth';

const routes = [
  {
    path: '/',
    component: CustomerLayout,
    children: [
      {
        path: '',
        name: 'storefront.home',
        component: Home,
        meta: {
          seo: {
            title: 'Maya Sree Fashion | Premium Ethnic Wear, Sarees & Designer Blouses',
            description: 'Discover timeless ethnic elegance at Maya Sree Fashion. Shop curated designer blouses, handloom sarees, bridal wear, and festive collections crafted with precision.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'shop',
        name: 'storefront.shop',
        component: Catalog,
        meta: {
          seo: {
            title: 'Shop Ethnic Wear, Sarees & Designer Blouses | Maya Sree Fashion',
            description: 'Browse our complete collection of designer blouses, silk sarees, and festive ethnic wear. Filter by category, occasion, and price at Maya Sree Fashion.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'products/:uuid',
        name: 'storefront.product.detail',
        component: ProductDetail,
      },
      {
        path: 'offers/:slug',
        name: 'storefront.bundle_offer',
        component: BundleOfferBuilder,
        meta: {
          seo: {
            title: 'Special Combo Offer | Maya Sree Fashion',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'cart',
        name: 'storefront.cart',
        component: Cart,
        meta: {
          seo: {
            title: 'Shopping Bag | Maya Sree Fashion',
            robots: 'noindex, nofollow',
          },
        },
      },
      {
        path: 'checkout',
        name: 'storefront.checkout',
        component: Checkout,
        meta: {
          seo: {
            title: 'Secure Checkout | Maya Sree Fashion',
            robots: 'noindex, nofollow',
          },
        },
      },
      {
        path: 'my-account',
        name: 'storefront.my_account',
        component: MyAccount,
        meta: {
          seo: {
            title: 'My Account | Maya Sree Fashion',
            robots: 'noindex, nofollow',
          },
        },
      },
      {
        path: 'about-us',
        name: 'storefront.about_us',
        component: AboutUs,
        meta: {
          seo: {
            title: 'About Us | Heritage & Craftsmanship | Maya Sree Fashion',
            description: 'Learn about Maya Sree Fashion — our heritage, artisan craftsmanship, and commitment to bringing premium modern ethnic fashion to women and families.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'contact-us',
        name: 'storefront.contact_us',
        component: ContactUs,
        meta: {
          seo: {
            title: 'Contact Us | Store Branches & Support | Maya Sree Fashion',
            description: 'Get in touch with Maya Sree Fashion for order support, bridal styling, wholesale inquiries, and store branch locations.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'privacy-policy',
        name: 'storefront.privacy_policy',
        component: PrivacyPolicy,
        meta: {
          seo: {
            title: 'Privacy Policy | Maya Sree Fashion',
            description: 'Learn how Maya Sree Fashion collects, protects, and uses your personal information securely.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'terms-conditions',
        name: 'storefront.terms_conditions',
        component: TermsConditions,
        meta: {
          seo: {
            title: 'Terms & Conditions | Maya Sree Fashion',
            description: 'Read the terms and conditions governing the use of the Maya Sree Fashion online store.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'refund-policy',
        name: 'storefront.refund_policy',
        component: RefundPolicy,
        meta: {
          seo: {
            title: 'Return & Refund Policy | Maya Sree Fashion',
            description: 'Review our hassle-free return, exchange, and refund policy for online purchases at Maya Sree Fashion.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'shipping-policy',
        name: 'storefront.shipping_policy',
        component: ShippingPolicy,
        meta: {
          seo: {
            title: 'Shipping Policy | Maya Sree Fashion',
            description: 'Read Maya Sree Fashion shipping timelines, domestic & express delivery charges, and order tracking information.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: 'faq',
        name: 'storefront.faq',
        component: FAQ,
        meta: {
          seo: {
            title: 'Frequently Asked Questions | Maya Sree Fashion',
            description: 'Find answers to common questions about sizing, orders, shipping, returns, and custom ethnic wear at Maya Sree Fashion.',
            robots: 'index, follow',
          },
        },
      },
      {
        path: ':pathMatch(.*)*',
        name: 'storefront.not_found',
        component: NotFound,
        meta: {
          seo: {
            title: 'Page Not Found (404) | Maya Sree Fashion',
            description: 'The page you are looking for could not be found on Maya Sree Fashion.',
            robots: 'noindex, nofollow',
          },
        },
      },
    ]
  },
  {
    path: '/login',
    name: 'storefront.login',
    component: SignIn,
    meta: {
      seo: {
        title: 'Sign In | Maya Sree Fashion',
        robots: 'noindex, nofollow',
      },
    },
  },
  {
    path: '/sign-in',
    redirect: '/login'
  },
  {
    path: '/admin',
    component: AdminLayout,
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'admin.dashboard',
        component: Dashboard,
      },
      {
        path: 'orders',
        name: 'admin.orders',
        component: OrderList,
        meta: { permission: 'orders' },
      },
      {
        path: 'orders/:id',
        name: 'admin.orders.show',
        component: OrderDetail,
        meta: { permission: 'orders' },
      },
      {
        path: 'returns',
        name: 'admin.returns',
        component: ReturnList,
        meta: { permission: 'returns' },
      },
      {
        path: 'returns/:id',
        name: 'admin.returns.show',
        component: ReturnDetail,
        meta: { permission: 'returns' },
      },
      {
        path: 'reports',
        name: 'admin.reports',
        component: ReportDashboard,
        meta: { permission: 'reports' },
      },
      {
        path: 'reports/sales-statement',
        name: 'admin.reports.sales_statement',
        component: SalesStatementReport,
        meta: { permission: 'reports' },
      },
      {
        path: 'reports/payments',
        name: 'admin.reports.payments',
        component: PaymentsReport,
        meta: { permission: 'reports' },
      },
      {
        path: 'reports/settlements',
        name: 'admin.reports.settlements',
        component: SettlementsReport,
        meta: { permission: 'reports' },
      },
      {
        path: 'audit-logs',
        name: 'admin.audit-logs',
        component: AuditLogList,
        meta: { permission: 'settings' },
      },
      {
        path: 'settings',
        name: 'admin.settings',
        component: SettingDashboard,
        meta: { permission: 'settings' },
      },
      {
        path: 'users',
        name: 'admin.users',
        component: UserList,
        meta: { permission: 'users' },
      },
      {
        path: 'users/create',
        name: 'admin.users.create',
        component: UserForm,
        meta: { permission: 'users.create' },
      },
      {
        path: 'users/:id/edit',
        name: 'admin.users.edit',
        component: UserForm,
        meta: { permission: 'users.edit' },
      },
      {
        path: 'roles',
        name: 'admin.roles',
        component: RoleList,
        meta: { permission: 'roles' },
      },
      {
        path: 'roles/create',
        name: 'admin.roles.create',
        component: RoleForm,
        meta: { permission: 'roles.create' },
      },
      {
        path: 'roles/:id/edit',
        name: 'admin.roles.edit',
        component: RoleForm,
        meta: { permission: 'roles.edit' },
      },
      {
        path: 'blog/posts',
        name: 'admin.blog.posts',
        component: BlogPostList,
        meta: { permission: 'blog' },
      },
      {
        path: 'blog/posts/create',
        name: 'admin.blog.posts.create',
        component: BlogPostForm,
        meta: { permission: 'blog.create' },
      },
      {
        path: 'blog/posts/:id/edit',
        name: 'admin.blog.posts.edit',
        component: BlogPostForm,
        meta: { permission: 'blog.edit' },
      },
      {
        path: 'couriers',
        name: 'admin.couriers',
        component: CourierList,
        meta: { permission: 'couriers' },
      },
      {
        path: 'coupons',
        name: 'admin.coupons',
        component: CouponList,
        meta: { permission: 'coupons' },
      },
      {
        path: 'coupons/create',
        name: 'admin.coupons.create',
        component: CouponForm,
        meta: { permission: 'coupons.create' },
      },
      {
        path: 'coupons/:id/edit',
        name: 'admin.coupons.edit',
        component: CouponForm,
        meta: { permission: 'coupons.edit' },
      },
      {
        path: 'bundle-offers',
        name: 'admin.bundle_offers',
        component: BundleOfferList,
        meta: { permission: 'products' },
      },
      {
        path: 'bundle-offers/create',
        name: 'admin.bundle_offers.create',
        component: BundleOfferForm,
        meta: { permission: 'products' },
      },
      {
        path: 'bundle-offers/:id/edit',
        name: 'admin.bundle_offers.edit',
        component: BundleOfferForm,
        meta: { permission: 'products' },
      },
      {
        path: 'promotions/history',
        name: 'admin.promotions.history',
        component: PromotionHistory,
        meta: { permission: 'products' },
      },
      {
        path: 'promotions/reports',
        name: 'admin.promotions.reports',
        component: CampaignReports,
        meta: { permission: 'reports' },
      },
      {
        path: 'instagram-reels',
        name: 'admin.instagram-reels',
        component: InstagramReelList,
        meta: { permission: 'reels' },
      },
      {
        path: 'categories',
        name: 'admin.categories',
        component: CategoryList,
        meta: { permission: 'categories' },
      },
      {
        path: 'tags',
        name: 'admin.tags',
        component: TagList,
        meta: { permission: 'tags' },
      },
      {
        path: 'colors',
        name: 'admin.colors',
        component: ColorList,
        meta: { permission: 'colors' },
      },
      {
        path: 'size-masters',
        name: 'admin.size-masters',
        component: SizeMasterList,
        meta: { permission: 'sizes' },
      },
      {
        path: 'products',
        name: 'admin.products',
        component: ProductList,
        meta: { permission: 'products' },
      },
      {
        path: 'products/create',
        name: 'admin.products.create',
        component: ProductForm,
        meta: { permission: 'products.create' },
      },
      {
        path: 'products/:id/edit',
        name: 'admin.products.edit',
        component: ProductForm,
        meta: { permission: 'products.edit' },
      },
      {
        path: 'reviews',
        name: 'admin.reviews',
        component: ReviewList,
        meta: { permission: 'reviews' },
      },
      {
        path: 'inward',
        name: 'admin.inward',
        component: InwardList,
        meta: { permission: 'inward' },
      },
      {
        path: 'inward/create',
        name: 'admin.inward.create',
        component: InwardForm,
        meta: { permission: 'inward.create' },
      },
      {
        path: 'stock-overview',
        redirect: { name: 'admin.inventory' },
      },
      {
        path: 'inventory',
        name: 'admin.inventory',
        component: InventoryList,
        meta: { permission: 'inventory' },
      },
      {
        path: 'stock-entry',
        redirect: { name: 'admin.inventory' },
      },
      {
        path: 'purchase-orders',
        name: 'admin.purchase-orders',
        component: PurchaseOrderList,
        meta: { permission: 'purchase_orders' },
      },
      {
        path: 'purchase-orders/create',
        name: 'admin.purchase-orders.create',
        component: PurchaseOrderForm,
        meta: { permission: 'purchase_orders.create' },
      },
      {
        path: 'purchase-orders/:id/edit',
        name: 'admin.purchase-orders.edit',
        component: PurchaseOrderForm,
        meta: { permission: 'purchase_orders.edit' },
      },
      {
        path: 'purchase-orders/:id/receive',
        name: 'admin.purchase-orders.receive',
        component: PurchaseOrderForm,
        meta: { permission: 'purchase_orders.edit' },
      },
      {
        path: 'customers',
        name: 'admin.customers',
        component: CustomerList,
        meta: { permission: 'customers' },
      },
      {
        path: 'customers/:id',
        name: 'admin.customers.show',
        component: CustomerProfile,
        meta: { permission: 'customers' },
      },
    ],
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'global.not_found',
    component: NotFound,
    meta: {
      seo: {
        title: 'Page Not Found (404) | Maya Sree Fashion',
        robots: 'noindex, nofollow',
      },
    },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition;
    } else {
      return { top: 0 };
    }
  },
});

router.beforeEach(async (to, from, next) => {
  const isAuthenticated = localStorage.getItem('auth_token');
  const isAdminRoute = to.path.startsWith('/admin') || to.matched.some(record => record.meta.requiresAuth || record.meta.requiresAdmin);

  if (isAdminRoute) {
    if (!isAuthenticated) {
      return next({ name: 'storefront.login', query: { redirect: to.fullPath } });
    }

    try {
      const authStore = useAuthStore();
      if (!authStore.user) {
        await authStore.fetchUser();
      }

      if (!authStore.user) {
        return next({ name: 'storefront.login', query: { redirect: to.fullPath } });
      }

      // Strictly check if user has an assigned staff/admin role
      if (!authStore.isAdminUser) {
        console.warn(`[RBAC] Access denied: User ${authStore.user.email} does not possess an administrative role.`);
        alert('Access Denied: The Admin Dashboard is restricted to role-assigned personnel only.');
        return next({ path: '/my-account' });
      }

      // Check granular permission restrictions for specific admin modules
      const requiredPermission = to.meta.permission;
      if (requiredPermission) {
        const isSuperAdmin = 
          authStore.user.roles?.some(r => r.name === 'super_admin') || 
          authStore.user.role_id === 1;

        if (!isSuperAdmin) {
          const userPermissions = authStore.user.roles?.flatMap(r => r.permissions?.map(p => p.name) || []) || [];
          
          let hasAccess = false;
          if (requiredPermission.includes('.')) {
            // Exact granular action check (e.g. 'products.create', 'products.edit')
            hasAccess = userPermissions.includes(requiredPermission);
          } else {
            // Module-level check (e.g. 'products', 'categories')
            hasAccess = userPermissions.includes(requiredPermission) ||
              userPermissions.some(p => p.startsWith(requiredPermission + '.') || p === requiredPermission);
          }

          if (!hasAccess) {
            console.warn(`[RBAC] Access denied to ${to.path}. Required permission: ${requiredPermission}`);
            alert(`Access Denied: You do not have permission (${requiredPermission}) to perform this action.`);
            if (from.path && from.path !== to.path && from.name) {
              return next(false);
            } else {
              return next({ path: '/admin' });
            }
          }
        }
      }
    } catch (err) {
      console.error('RBAC permission evaluation failed:', err);
      return next({ path: '/my-account' });
    }

    return next();
  }

  next();
});

router.afterEach((to) => {
  if (to.path.startsWith('/admin')) {
    setSeo({
      title: 'Admin Portal | Maya Sree Fashion',
      description: 'Administrative portal for Maya Sree Fashion.',
      canonical: buildCanonicalUrl(to.path),
      robots: 'noindex, nofollow',
      jsonLd: null,
    });
    return;
  }

  if (to.meta?.seo) {
    setSeo({
      ...to.meta.seo,
      canonical: buildCanonicalUrl(to.path),
    });
  }
});

export default router;
