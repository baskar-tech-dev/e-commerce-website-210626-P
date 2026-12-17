<template>
    <div class="admin-page__header">
        <div class="admin-page__title-section">
            <h1 class="admin-page__title">Store & System Settings</h1>
            <span class="admin-page__subtitle"
                >Configure general business variables, active payment gateway
                toggles, and SMTP email parameters.</span
            >
        </div>
    </div>

    <div
        class="responsive-grid-1-3"
        style="gap: var(--spacing-lg); margin-top: var(--spacing-md); min-width: 0; max-width: 100%;"
    >
        <!-- Left Column: Tab list -->
        <div
            class="glass-panel"
            style="
                padding: var(--spacing-md);
                height: fit-content;
                display: flex;
                flex-direction: column;
                gap: var(--spacing-xs);
                min-width: 220px;
                max-width: 260px;
            "
        >
            <button
                v-for="tab in availableTabs"
                :key="tab"
                type="button"
                @click="activeTab = tab"
                :class="[
                    'btn',
                    activeTab === tab ? 'btn--primary' : 'btn--secondary',
                ]"
                style="
                    text-align: left;
                    text-transform: capitalize;
                    justify-content: flex-start;
                "
            >
                <span v-if="tab === 'general'">🏪 General Store</span>
                <span v-else-if="tab === 'branches'">🏢 Store Branches & Addresses</span>
                <span v-else-if="tab === 'shipping'">🚚 Shipping & Delivery</span>
                <span v-else-if="tab === 'payment'">💳 Payment Gateways</span>
                <span v-else-if="tab === 'email'">✉️ Notifications (SMTP)</span>
                <span v-else-if="tab === 'announcement'"
                    >📢 Announcement Ticker</span
                >
                <span v-else-if="tab === 'welcome_gift'"
                    >🎁 Welcome Gift Modal</span
                >
                <span v-else-if="tab === 'reviews'"
                    >⭐ Product Reviews</span
                >
                <span v-else-if="tab === 'edit_badges'"
                    >✨ Maya Sree Edit Badges</span
                >
                <span v-else-if="tab === 'occasions'"
                    >🎉 Shop By Occasions</span
                >
                <span v-else-if="tab === 'sku'"
                    >🏷️ SKU Configuration</span
                >
                <span v-else-if="tab === 'hero_slides'" style="color: #6E1F3A; font-weight: 700;"
                    >👑 🖼️ Hero Banner Slides</span
                >
                <span v-else-if="tab === 'story_image'" style="color: #6E1F3A; font-weight: 700;"
                    >👑 📖 Our Story Image</span
                >
                <span v-else-if="tab === 'festival_mode'" style="color: #6E1F3A; font-weight: 700;"
                    >🎉 🪔 Festival Mode</span
                >
            </button>
        </div>

        <!-- Right Column: Settings Tab Pane Form -->
        <div class="glass-panel" style="padding: var(--spacing-lg); min-width: 0; max-width: 100%; overflow: hidden;">
            <div v-if="loading" style="text-align: center; padding: 4rem">
                <div class="stat-card__value" style="font-size: 1.2rem">
                    Loading store settings...
                </div>
            </div>

            <form v-else @submit.prevent="saveSettings">
                <!-- Tab 1: General Details -->
                <div
                    v-if="activeTab === 'general'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-md);
                    "
                >
                    <div
                        class="card-header-title"
                        style="margin-bottom: var(--spacing-xs)"
                    >
                        General Details
                    </div>

                    <div class="form-group">
                        <label class="form-label">Store Profile Name *</label>
                        <input
                            type="text"
                            v-model="settings.general.store_name"
                            class="form-input"
                            required
                        />
                    </div>

                    <div
                        class="responsive-grid-1-1"
                        style="gap: var(--spacing-md)"
                    >
                        <div class="form-group">
                            <label class="form-label"
                                >Customer Support Email *</label
                            >
                            <input
                                type="email"
                                v-model="settings.general.contact_email"
                                class="form-input"
                                required
                            />
                        </div>
                        <div class="form-group">
                            <label class="form-label"
                                >Contact Helpline Phone *</label
                            >
                            <input
                                type="text"
                                v-model="settings.general.contact_phone"
                                class="form-input"
                                required
                            />
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label"
                            >Store Currency Setting *</label
                        >
                        <select
                            v-model="settings.general.currency"
                            class="form-input"
                            required
                        >
                            <option value="INR">INR (₹) - Indian Rupee</option>
                            <option value="USD">USD ($) - US Dollar</option>
                            <option value="EUR">EUR (€) - Euro</option>
                            <option value="GBP">GBP (£) - British Pound</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label"
                            >Primary Warehouse Address</label
                        >
                        <textarea
                            v-model="settings.general.store_address"
                            class="form-input"
                            style="height: 80px; resize: vertical"
                        ></textarea>
                    </div>
                </div>

                <!-- Tab: Store Branches & Addresses -->
                <div
                    v-if="activeTab === 'branches'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-md);
                    "
                >
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px;">
                        <div>
                            <div class="card-header-title" style="margin-bottom: 2px;">
                                🏢 Maya Sree Fashion - Store Branches & Locations
                            </div>
                            <p style="font-size: 0.82rem; color: var(--color-text-muted); margin: 0;">
                                Multi-branch physical locations displayed on the Contact Us storefront page with live Google Map embed integration.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            class="btn btn--secondary btn--sm" 
                            @click="addAdminBranch"
                            style="font-size: 0.82rem;"
                        >
                            ➕ Add New Branch
                        </button>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 0.5rem;">
                        <div 
                            v-for="(b, idx) in adminBranchesList" 
                            :key="b.id || idx" 
                            style="background: #FAF8F5; border: 1.5px solid #E8DDD3; border-radius: 12px; padding: 1.25rem; display: flex; flex-direction: column; gap: 0.75rem;"
                        >
                            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.5rem;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="font-weight: 700; color: #5B163A; font-size: 0.95rem;">
                                        Branch #{{ idx + 1 }}: {{ b.name || 'Untitled Branch' }}
                                    </span>
                                    <span v-if="b.is_primary" style="font-size: 0.7rem; font-weight: 700; background: rgba(212, 175, 55, 0.2); color: #854d0e; padding: 2px 8px; border-radius: 10px;">
                                        ★ Primary
                                    </span>
                                </div>
                                <button 
                                    v-if="adminBranchesList.length > 1" 
                                    type="button" 
                                    class="btn btn--danger btn--sm" 
                                    @click="askRemoveAdminBranch(idx)" 
                                    style="font-size: 0.72rem; padding: 2px 8px;"
                                >
                                    🗑️ Remove
                                </button>
                            </div>

                            <div class="responsive-grid-1-1" style="gap: 12px;">
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">Branch Name *</label>
                                    <input type="text" v-model="b.name" class="form-input" required />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">Branch Category / Tag</label>
                                    <input type="text" v-model="b.branch_tag" class="form-input" placeholder="Flagship Boutique" />
                                </div>
                            </div>

                            <div class="form-group" style="margin: 0;">
                                <label class="form-label" style="font-size: 0.8rem;">Full Physical Address *</label>
                                <textarea v-model="b.address" class="form-input" style="height: 60px; resize: vertical;" required></textarea>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">City *</label>
                                    <input type="text" v-model="b.city" class="form-input" required />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">State *</label>
                                    <input type="text" v-model="b.state" class="form-input" required />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">Postal Pincode</label>
                                    <input type="text" v-model="b.postal_code" class="form-input" />
                                </div>
                            </div>

                            <div class="responsive-grid-1-1" style="gap: 12px;">
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">Phone Helpline</label>
                                    <input type="text" v-model="b.phone" class="form-input" placeholder="+91 99442 85102" />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">Email Address</label>
                                    <input type="email" v-model="b.email" class="form-input" placeholder="sales@mayasreefashion.com" />
                                </div>
                            </div>

                            <div class="form-group" style="margin: 0;">
                                <label class="form-label" style="font-size: 0.8rem;">Working Hours</label>
                                <input type="text" v-model="b.working_hours" class="form-input" placeholder="Mon – Sat: 9:30 AM – 8:00 PM" />
                            </div>

                            <div class="responsive-grid-1-1" style="gap: 12px;">
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">Google Maps Embed URL *</label>
                                    <input type="url" v-model="b.map_embed_url" class="form-input" placeholder="https://maps.google.com/maps?q=...&output=embed" />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">Google Maps Directions Link</label>
                                    <input type="url" v-model="b.map_url" class="form-input" placeholder="https://maps.google.com/?q=..." />
                                </div>
                            </div>

                            <!-- Live Map Preview in Admin -->
                            <div v-if="b.map_embed_url" style="margin-top: 4px;">
                                <span style="font-size: 0.74rem; font-weight: 600; color: #166534;">Map Preview:</span>
                                <div style="height: 140px; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; margin-top: 4px;">
                                    <iframe :src="b.map_embed_url" style="width: 100%; height: 100%; border: 0;" loading="lazy"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Shipping & Delivery Rates -->
                <div
                    v-if="activeTab === 'shipping'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-md);
                    "
                >
                    <div
                        class="card-header-title"
                        style="margin-bottom: var(--spacing-xs); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;"
                    >
                        <span>🚚 State-Based Shipping & Delivery Rates</span>
                        <span style="font-size: 0.8rem; font-weight: normal; color: var(--color-text-muted);">
                            Configure state delivery charges and threshold for Free Delivery
                        </span>
                    </div>

                    <!-- Highlights row: Free Shipping Threshold & Default Base Rate -->
                    <div class="responsive-grid-1-1" style="gap: var(--spacing-md)">
                        <div style="background: #FAF8F5; border: 1px solid #E8DDD3; border-radius: 12px; padding: 1.25rem; display: flex; flex-direction: column; gap: 0.5rem;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <label class="form-label" style="font-weight: 700; color: #5B163A; margin: 0; font-size: 0.95rem;">
                                    🎁 Free Delivery Minimum Order Amount (₹) *
                                </label>
                                <span class="badge badge--success" style="font-weight: bold; font-size: 0.75rem;">Active</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="font-weight: bold; font-size: 1.2rem; color: #5B163A;">₹</span>
                                <input
                                    type="number"
                                    v-model.number="settings.shipping.free_shipping_threshold"
                                    class="form-input"
                                    style="font-size: 1.1rem; font-weight: 700; color: #5B163A;"
                                    min="0"
                                    required
                                />
                            </div>
                            <span style="font-size: 0.78rem; color: #64748b;">
                                Orders equal to or above ₹{{ settings.shipping.free_shipping_threshold }} will automatically get <strong>100% FREE delivery</strong> across all Indian states.
                            </span>
                        </div>

                        <div style="background: #FAF8F5; border: 1px solid #E8DDD3; border-radius: 12px; padding: 1.25rem; display: flex; flex-direction: column; gap: 0.5rem;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <label class="form-label" style="font-weight: 700; color: #1e293b; margin: 0; font-size: 0.95rem;">
                                    📦 Default Base Shipping Fee (₹) *
                                </label>
                                <span class="badge badge--secondary" style="font-size: 0.75rem;">Fallback Rate</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="font-weight: bold; font-size: 1.2rem; color: #1e293b;">₹</span>
                                <input
                                    type="number"
                                    v-model.number="settings.shipping.default_shipping_fee"
                                    class="form-input"
                                    style="font-size: 1.1rem; font-weight: 700;"
                                    min="0"
                                    required
                                />
                            </div>
                            <span style="font-size: 0.78rem; color: #64748b;">
                                Applied as the delivery charge for orders under ₹{{ settings.shipping.free_shipping_threshold }} if no custom state rate is specified.
                            </span>
                        </div>
                    </div>

                    <!-- Dispatch Time & Banner Text -->
                    <div class="responsive-grid-1-1" style="gap: var(--spacing-md)">
                        <div class="form-group">
                            <label class="form-label" style="font-weight: 600;">⏱️ Estimated Dispatch Time Text</label>
                            <input
                                type="text"
                                v-model="settings.shipping.dispatch_time_text"
                                class="form-input"
                                placeholder="e.g. 3-5 working days"
                            />
                        </div>
                        <div class="form-group">
                            <label class="form-label" style="font-weight: 600;">📢 Storefront Shipping Promo Text</label>
                            <input
                                type="text"
                                v-model="settings.shipping.shipping_banner_text"
                                class="form-input"
                                placeholder="e.g. Free Shipping on orders above ₹1,999"
                            />
                        </div>
                    </div>

                    <!-- State-wise Shipping Rates Configuration Table -->
                    <div style="margin-top: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; flex-wrap: wrap; gap: 8px;">
                            <div>
                                <h3 style="margin: 0; font-size: 1.05rem; color: #5B163A; font-weight: 700;">
                                    State-Specific Delivery Rates (for orders under ₹{{ settings.shipping.free_shipping_threshold }})
                                </h3>
                                <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: #64748b;">
                                    Set customized shipping costs per Indian State / Union Territory.
                                </p>
                            </div>

                            <!-- Quick Preset Actions -->
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <button
                                    type="button"
                                    class="btn btn--secondary btn--sm"
                                    @click="applyZonePreset('south', 50)"
                                    title="Set TN, KL, KA, AP, TS, PY to ₹50"
                                >
                                    🌴 Set Zone 1 (Regional) to ₹50
                                </button>
                                <button
                                    type="button"
                                    class="btn btn--secondary btn--sm"
                                    @click="applyZonePreset('rest', 100)"
                                    title="Set other states to ₹100"
                                >
                                    🇮🇳 Set Rest of India to ₹100
                                </button>
                            </div>
                        </div>

                        <!-- Search Filter for State Table -->
                        <div style="margin-bottom: 0.75rem;">
                            <input
                                type="text"
                                v-model="stateSearchQuery"
                                placeholder="🔍 Search state name (e.g. Tamil Nadu, Kerala, Maharashtra)..."
                                class="form-input"
                                style="max-width: 380px; font-size: 0.85rem;"
                            />
                        </div>

                        <div style="border: 1px solid #E8DDD3; border-radius: 10px; overflow-x: auto; max-width: 100%; background: #ffffff; scrollbar-width: thin;">
                            <table class="admin-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem; min-width: 600px;">
                                <thead>
                                    <tr style="background: #FAF8F5; border-bottom: 2px solid #E8DDD3; color: #64748b; font-size: 0.78rem; text-transform: uppercase;">
                                        <th style="padding: 10px 14px; width: 50px;">#</th>
                                        <th style="padding: 10px 14px;">State / Union Territory</th>
                                        <th style="padding: 10px 14px; width: 140px;">Region</th>
                                        <th style="padding: 10px 14px; width: 180px;">Shipping Charge (₹)</th>
                                        <th style="padding: 10px 14px; width: 120px; text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr 
                                        v-for="(st, idx) in filteredStatesList" 
                                        :key="st.name"
                                        style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s ease;"
                                        :style="{ background: st.isSouth ? 'rgba(212, 175, 55, 0.04)' : 'transparent' }"
                                    >
                                        <td style="padding: 10px 14px; color: #94a3b8; font-size: 0.8rem;">{{ idx + 1 }}</td>
                                        <td style="padding: 10px 14px; font-weight: 600; color: #1e293b;">
                                            {{ st.name }}
                                        </td>
                                        <td style="padding: 10px 14px;">
                                            <span 
                                                class="badge" 
                                                :style="st.isSouth ? 'background: #5B163A; color: #fff;' : 'background: #f1f5f9; color: #475569;'"
                                                style="font-size: 0.72rem; padding: 2px 8px; border-radius: 4px;"
                                            >
                                                {{ st.region }}
                                            </span>
                                        </td>
                                        <td style="padding: 10px 14px;">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <span style="font-weight: bold; color: #5B163A;">₹</span>
                                                <input
                                                    type="number"
                                                    v-model.number="settings.shipping.state_rates[st.name]"
                                                    class="form-input"
                                                    style="width: 100px; padding: 4px 8px; height: 34px; font-weight: 600;"
                                                    min="0"
                                                    :placeholder="String(settings.shipping.default_shipping_fee || 100)"
                                                />
                                            </div>
                                        </td>
                                        <td style="padding: 10px 14px; text-align: right;">
                                            <button
                                                type="button"
                                                class="btn btn--secondary btn--sm"
                                                style="font-size: 0.75rem; padding: 3px 8px;"
                                                @click="settings.shipping.state_rates[st.name] = settings.shipping.default_shipping_fee"
                                                title="Reset to default fee"
                                            >
                                                Reset
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Payment Gateways -->
                <div
                    v-if="activeTab === 'payment'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-md);
                    "
                >
                    <div
                        class="card-header-title"
                        style="margin-bottom: var(--spacing-xs)"
                    >
                        Active Gateways Toggles
                    </div>

                    <!-- COD Active -->
                    <div
                        style="
                            background: rgba(255, 255, 255, 0.02);
                            border: 1px solid var(--color-border);
                            border-radius: 8px;
                            padding: var(--spacing-md);
                            display: flex;
                            flex-direction: column;
                            gap: 0.25rem;
                        "
                    >
                        <label
                            style="
                                display: flex;
                                align-items: center;
                                gap: 0.5rem;
                                color: #1e293b;
                                font-weight: bold;
                                cursor: pointer;
                            "
                        >
                            <input
                                type="checkbox"
                                v-model="settings.payment.cod_active"
                            />
                            Cash on Delivery (COD)
                        </label>
                        <span
                            style="
                                font-size: 0.75rem;
                                color: var(--color-text-muted);
                                margin-left: 1.5rem;
                            "
                        >
                            Enables buyers to pay at their doorstep in cash upon
                            receiving package shipments.
                        </span>
                    </div>

                    <!-- Cashfree Payments Active -->
                    <div
                        style="
                            background: rgba(255, 255, 255, 0.02);
                            border: 1px solid var(--color-border);
                            border-radius: 8px;
                            padding: var(--spacing-md);
                            display: flex;
                            flex-direction: column;
                            gap: var(--spacing-md);
                        "
                    >
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                gap: 0.25rem;
                            "
                        >
                            <label
                                style="
                                    display: flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    color: #1e293b;
                                    font-weight: bold;
                                    cursor: pointer;
                                "
                            >
                                <input
                                    type="checkbox"
                                    v-model="settings.payment.cashfree_active"
                                />
                                Cashfree Payments Gateway API
                            </label>
                            <span
                                style="
                                    font-size: 0.75rem;
                                    color: var(--color-text-muted);
                                    margin-left: 1.5rem;
                                "
                            >
                                Enables online Credit/Debit Card, NetBanking,
                                and UPI checkout options via Cashfree.
                            </span>
                        </div>

                        <!-- Cashfree Config Inputs -->
                        <div
                            v-if="settings.payment.cashfree_active"
                            class="responsive-grid-1-1"
                            style="gap: var(--spacing-md); margin-left: 1.5rem"
                        >
                            <div class="form-group">
                                <label class="form-label"
                                    >Environment *</label
                                >
                                <select
                                    v-model="settings.payment.cashfree_environment"
                                    class="form-input"
                                >
                                    <option value="sandbox">Sandbox (Testing)</option>
                                    <option value="production">Production (Live)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label"
                                    >Cashfree App ID *</label
                                >
                                <input
                                    type="text"
                                    v-model="settings.payment.cashfree_app_id"
                                    class="form-input"
                                    placeholder="e.g. TEST123456..."
                                    required
                                />
                            </div>
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label"
                                    >Cashfree Secret Key *</label
                                >
                                <input
                                    type="password"
                                    v-model="settings.payment.cashfree_secret_key"
                                    class="form-input"
                                    placeholder="Enter Cashfree Secret Key"
                                    required
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Notification (SMTP & Order Alerts) -->
                <div
                    v-if="activeTab === 'email'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-lg);
                    "
                >
                    <!-- Section 1: Order Placement Email Alerts -->
                    <div style="background: #FAF8F5; border: 1px solid #E8DDD3; border-radius: 12px; padding: 1.5rem; display: flex; flex-direction: column; gap: var(--spacing-md);">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; border-bottom: 1px solid #E8DDD3; padding-bottom: 0.75rem;">
                            <div>
                                <h3 style="margin: 0; font-size: 1.1rem; color: #5B163A; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                                    🛍️ Order Placement Email Notifications
                                </h3>
                                <p style="margin: 3px 0 0 0; font-size: 0.82rem; color: #64748B;">
                                    Automatically send a detailed breakdown of newly placed orders (products, sizes, quantities, and cost totals) to your designated primary mailbox.
                                </p>
                            </div>
                            <span
                                class="badge"
                                :style="settings.email.order_notification_enabled ? 'background: #DCFCE7; color: #166534;' : 'background: #F1F5F9; color: #64748B;'"
                                style="font-weight: 700; font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;"
                            >
                                {{ settings.email.order_notification_enabled ? '✓ Notifications Active' : '✕ Disabled' }}
                            </span>
                        </div>

                        <!-- Enable/Disable Switch -->
                        <div
                            style="
                                background: #FFFFFF;
                                border: 1px solid #E8DDD3;
                                border-radius: 8px;
                                padding: var(--spacing-md);
                                display: flex;
                                flex-direction: column;
                                gap: 0.25rem;
                            "
                        >
                            <label
                                style="
                                    display: flex;
                                    align-items: center;
                                    gap: 0.6rem;
                                    color: #1e293b;
                                    font-weight: 700;
                                    font-size: 0.95rem;
                                    cursor: pointer;
                                    user-select: none;
                                "
                            >
                                <input
                                    type="checkbox"
                                    v-model="settings.email.order_notification_enabled"
                                    style="width: 18px; height: 18px; cursor: pointer; accent-color: #5B163A;"
                                />
                                Enable Instant Email Alerts on New Orders
                            </label>
                            <span
                                style="
                                    font-size: 0.78rem;
                                    color: var(--color-text-muted);
                                    margin-left: 2rem;
                                "
                            >
                                When enabled, an email notification is automatically dispatched upon order checkout with customer address, product variants, and total price breakdown.
                            </span>
                        </div>

                        <!-- Recipient Email Configuration Inputs -->
                        <div class="responsive-grid-1-1" style="gap: var(--spacing-md)">
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 700; color: #5B163A; display: flex; align-items: center; justify-content: space-between;">
                                    <span>Primary Notification Email Address *</span>
                                    <span class="badge" style="background: #5B163A; color: #FFFFFF; font-size: 0.7rem;">Primary Recipient</span>
                                </label>
                                <input
                                    type="email"
                                    v-model="settings.email.primary_order_email"
                                    placeholder="e.g. orders@mayasree.com or admin@mayasree.com"
                                    class="form-input"
                                    style="font-weight: 600;"
                                    :required="settings.email.order_notification_enabled"
                                />
                                <span style="font-size: 0.75rem; color: #64748B;">
                                    Main mailbox that will receive all customer order placement alerts and invoice summaries.
                                </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="font-weight: 700; color: #1E293B;">
                                    Additional Notification Emails (Optional CC)
                                </label>
                                <input
                                    type="text"
                                    v-model="settings.email.additional_order_emails"
                                    placeholder="e.g. manager@mayasree.com, warehouse@mayasree.com"
                                    class="form-input"
                                />
                                <span style="font-size: 0.75rem; color: #64748B;">
                                    Separate multiple secondary email addresses with commas. They will receive copies (CC).
                                </span>
                            </div>
                        </div>

                        <!-- Live Test Email Utility -->
                        <div style="background: #FFFFFF; border: 1px dashed #D4AF37; border-radius: 8px; padding: 1rem; margin-top: 0.25rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                                <div style="flex: 1; min-width: 250px;">
                                    <span style="font-weight: 700; font-size: 0.88rem; color: #5B163A; display: flex; align-items: center; gap: 6px;">
                                        ⚡ Test Email Dispatch
                                    </span>
                                    <p style="margin: 2px 0 0 0; font-size: 0.75rem; color: #64748B;">
                                        Verify your outgoing mail server setup and ensure email deliverability.
                                    </p>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                    <input
                                        type="email"
                                        v-model="testEmailInput"
                                        :placeholder="settings.email.primary_order_email || 'Enter test email...'"
                                        class="form-input"
                                        style="width: 240px; height: 38px; font-size: 0.85rem;"
                                    />
                                    <button
                                        type="button"
                                        class="btn btn--secondary btn--sm"
                                        :disabled="testingEmail"
                                        @click="handleSendTestEmail"
                                        style="height: 38px; padding: 0 16px; font-weight: 700;"
                                    >
                                        {{ testingEmail ? 'Sending...' : '🚀 Send Test Email' }}
                                    </button>
                                </div>
                            </div>

                            <div v-if="testEmailStatus.show" style="margin-top: 10px;">
                                <div
                                    :class="testEmailStatus.success ? 'badge--success' : 'badge--danger'"
                                    style="padding: 8px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 600; display: inline-block; width: 100%; box-sizing: border-box;"
                                >
                                    {{ testEmailStatus.message }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Daily Cashfree Payment & Settlement Reconciliation Report -->
                    <div style="background: #FAF8F5; border: 1px solid #E8DDD3; border-radius: 12px; padding: 1.5rem; display: flex; flex-direction: column; gap: var(--spacing-md);">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; border-bottom: 1px solid #E8DDD3; padding-bottom: 0.75rem;">
                            <div>
                                <h3 style="margin: 0; font-size: 1.1rem; color: #5B163A; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                                    📊 Daily Cashfree Payment & Settlement Report
                                </h3>
                                <p style="margin: 3px 0 0 0; font-size: 0.82rem; color: #64748B;">
                                    Automated executive report delivering daily gross revenue, net bank settlements, UTR numbers, and CSV ledger attachments every morning.
                                </p>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span class="badge" style="background: #FAF5F0; border: 1px solid rgba(212, 175, 55, 0.4); color: #8A6D3B; font-weight: 700; font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;">
                                    ⏰ Scheduled: {{ formatReportTimeDisplay(settings.email.daily_payment_report_time) }} IST
                                </span>
                                <span
                                    class="badge"
                                    :style="settings.email.daily_payment_report_enabled ? 'background: #DCFCE7; color: #166534;' : 'background: #F1F5F9; color: #64748B;'"
                                    style="font-weight: 700; font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;"
                                >
                                    {{ settings.email.daily_payment_report_enabled ? '✓ Automated Daily' : '✕ Disabled' }}
                                </span>
                            </div>
                        </div>

                        <!-- Enable/Disable Switch -->
                        <div
                            style="
                                background: #FFFFFF;
                                border: 1px solid #E8DDD3;
                                border-radius: 8px;
                                padding: var(--spacing-md);
                                display: flex;
                                flex-direction: column;
                                gap: 0.25rem;
                            "
                        >
                            <label
                                style="
                                    display: flex;
                                    align-items: center;
                                    gap: 0.6rem;
                                    color: #1e293b;
                                    font-weight: 700;
                                    font-size: 0.95rem;
                                    cursor: pointer;
                                    user-select: none;
                                "
                            >
                                <input
                                    type="checkbox"
                                    v-model="settings.email.daily_payment_report_enabled"
                                    style="width: 18px; height: 18px; cursor: pointer; accent-color: #5B163A;"
                                />
                                Enable Scheduled Daily Payment & Settlement Report Dispatch
                            </label>
                            <span
                                style="
                                    font-size: 0.78rem;
                                    color: var(--color-text-muted);
                                    margin-left: 2rem;
                                "
                            >
                                Automatically compiles yesterday's Cashfree payments, bank settlement status, UTR reference, and order breakdown at your configured time below.
                            </span>
                        </div>

                        <!-- Delivery Time & Recipient Inputs -->
                        <div class="responsive-grid-1-1" style="gap: var(--spacing-md)">
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 700; color: #5B163A; display: flex; align-items: center; justify-content: space-between;">
                                    <span>⏰ Daily Delivery Time (IST) *</span>
                                    <span class="badge" style="background: #FAF5F0; border: 1px solid rgba(212, 175, 55, 0.4); color: #8A6D3B; font-size: 0.7rem;">IST Timezone</span>
                                </label>
                                <input
                                    type="time"
                                    v-model="settings.email.daily_payment_report_time"
                                    class="form-input"
                                    style="font-weight: 700; font-size: 1rem; color: #5B163A;"
                                    required
                                />
                                <span style="font-size: 0.75rem; color: #64748B;">
                                    Report is automatically dispatched every day at this exact time (e.g. 08:30 for 8:30 AM).
                                </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="font-weight: 700; color: #5B163A; display: flex; align-items: center; justify-content: space-between;">
                                    <span>Report Recipient Email(s)</span>
                                    <span class="badge" style="background: #5B163A; color: #FFFFFF; font-size: 0.7rem;">Primary Recipients</span>
                                </label>
                                <input
                                    type="text"
                                    v-model="settings.email.daily_payment_report_recipients"
                                    :placeholder="settings.email.primary_order_email || 'e.g. accounts@mayasree.com, finance@mayasree.com'"
                                    class="form-input"
                                    style="font-weight: 600;"
                                />
                                <span style="font-size: 0.75rem; color: #64748B;">
                                    Separate multiple emails with commas. If left empty, defaults to your Primary Notification Email.
                                </span>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 0.25rem;">
                            <label class="form-label" style="font-weight: 700; color: #1E293B;">
                                Additional Report CC Recipients (Optional)
                            </label>
                            <input
                                type="text"
                                v-model="settings.email.daily_payment_report_cc"
                                placeholder="e.g. auditor@domain.com, management@domain.com"
                                class="form-input"
                            />
                            <span style="font-size: 0.75rem; color: #64748B;">
                                Additional stakeholders to receive a carbon copy (CC) of the report and CSV sheet.
                            </span>
                        </div>
                    </div>

                    <!-- Section 3: Outgoing SMTP Mailer Settings -->
                    <div>
                        <div
                            class="card-header-title"
                            style="margin-bottom: var(--spacing-xs); font-size: 1.05rem;"
                        >
                            ⚙️ Outgoing SMTP Mailer Settings
                        </div>
                        <p style="margin: 0 0 var(--spacing-md) 0; font-size: 0.82rem; color: #64748B;">
                            Configure your SMTP host and authentication credentials for sending transactional emails.
                        </p>

                        <div
                            class="responsive-grid-3-1"
                            style="gap: var(--spacing-md)"
                        >
                            <div class="form-group">
                                <label class="form-label"
                                    >SMTP Mailer Hostserver</label
                                >
                                <input
                                    type="text"
                                    v-model="settings.email.smtp_host"
                                    placeholder="e.g. smtp.mailgun.org or smtp.gmail.com"
                                    class="form-input"
                                />
                            </div>
                            <div class="form-group">
                                <label class="form-label">SMTP Port</label>
                                <input
                                    type="number"
                                    v-model.number="settings.email.smtp_port"
                                    placeholder="587"
                                    class="form-input"
                                />
                            </div>
                        </div>

                        <div
                            class="responsive-grid-1-1"
                            style="gap: var(--spacing-md); margin-top: var(--spacing-sm);"
                        >
                            <div class="form-group">
                                <label class="form-label">SMTP Username</label>
                                <input
                                    type="text"
                                    v-model="settings.email.smtp_username"
                                    placeholder="Enter SMTP username or API key"
                                    class="form-input"
                                />
                            </div>
                            <div class="form-group">
                                <label class="form-label">SMTP Password</label>
                                <input
                                    type="password"
                                    v-model="settings.email.smtp_password"
                                    placeholder="Enter SMTP password"
                                    class="form-input"
                                />
                            </div>
                        </div>

                        <div
                            class="responsive-grid-1-1"
                            style="gap: var(--spacing-md); margin-top: var(--spacing-sm);"
                        >
                            <div class="form-group">
                                <label class="form-label"
                                    >Sender Name (Display Name)</label
                                >
                                <input
                                    type="text"
                                    v-model="settings.email.sender_name"
                                    placeholder="e.g. Maya Sree Fashion"
                                    class="form-input"
                                />
                            </div>
                            <div class="form-group">
                                <label class="form-label"
                                    >Sender Email Address</label
                                >
                                <input
                                    type="email"
                                    v-model="settings.email.sender_email"
                                    placeholder="e.g. notifications@mayasree.com"
                                    class="form-input"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 4: Announcement Ticker Master -->
                <div
                    v-if="activeTab === 'announcement'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-md);
                    "
                >
                    <div
                        class="card-header-title"
                        style="margin-bottom: var(--spacing-xs)"
                    >
                        Storefront Announcement Ticker
                    </div>

                    <!-- Live Preview Banner Block -->
                    <div style="margin-bottom: var(--spacing-md)">
                        <label
                            class="form-label"
                            style="
                                font-weight: bold;
                                display: flex;
                                align-items: center;
                                gap: 8px;
                            "
                        >
                            ✨ Live Interactive Preview (Unsaved Changes)
                        </label>
                        <div
                            style="
                                border: 1px solid var(--color-border);
                                border-radius: 8px;
                                overflow: hidden;
                                background: #f8fafc;
                                padding: 10px;
                            "
                        >
                            <StorefrontAnnouncementBar
                                :preview-items="announcementsList"
                                :preview-config="settings.announcement.config"
                            />
                        </div>
                    </div>

                    <!-- Enable & Sticky Toggle -->
                    <div
                        class="responsive-grid-1-1"
                        style="
                            gap: var(--spacing-md);
                            grid-template-columns: 1fr 1fr;
                        "
                    >
                        <div
                            style="
                                background: rgba(255, 255, 255, 0.02);
                                border: 1px solid var(--color-border);
                                border-radius: 8px;
                                padding: var(--spacing-md);
                                display: flex;
                                flex-direction: column;
                                gap: 0.25rem;
                            "
                        >
                            <label
                                style="
                                    display: flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    color: #1e293b;
                                    font-weight: bold;
                                    cursor: pointer;
                                    user-select: none;
                                "
                            >
                                <input
                                    type="checkbox"
                                    v-model="
                                        settings.announcement.config.is_enabled
                                    "
                                />
                                Enable Announcement Bar
                            </label>
                            <span
                                style="
                                    font-size: 0.75rem;
                                    color: var(--color-text-muted);
                                "
                            >
                                Toggles the visibility of the announcement bar
                                on the storefront header.
                            </span>
                        </div>

                        <div
                            style="
                                background: rgba(255, 255, 255, 0.02);
                                border: 1px solid var(--color-border);
                                border-radius: 8px;
                                padding: var(--spacing-md);
                                display: flex;
                                flex-direction: column;
                                gap: 0.25rem;
                            "
                        >
                            <label
                                style="
                                    display: flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    color: #1e293b;
                                    font-weight: bold;
                                    cursor: pointer;
                                    user-select: none;
                                "
                            >
                                <input
                                    type="checkbox"
                                    v-model="
                                        settings.announcement.config.is_sticky
                                    "
                                />
                                Sticky Position
                            </label>
                            <span
                                style="
                                    font-size: 0.75rem;
                                    color: var(--color-text-muted);
                                "
                            >
                                Keeps the announcement bar fixed at the top of
                                the viewport when scrolling.
                            </span>
                        </div>
                    </div>

                    <!-- Style Configuration (Mode, Speed, Colors) -->
                    <div
                        class="responsive-grid-1-1"
                        style="
                            gap: var(--spacing-md);
                            grid-template-columns: 1fr 1fr;
                        "
                    >
                        <!-- Animation Mode & Speed -->
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                gap: var(--spacing-md);
                            "
                        >
                            <div class="form-group">
                                <label class="form-label"
                                    >Ticker Scrolling Mode</label
                                >
                                <select
                                    v-model="settings.announcement.config.mode"
                                    class="form-input"
                                >
                                    <option value="marquee">
                                        Seamless Continuous Ticker (Marquee)
                                    </option>
                                    <option value="slide">
                                        One-by-One Slide Carousel
                                    </option>
                                    <option value="fade">
                                        One-by-One Fade Carousel
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Animation Speed / Slide Interval:
                                    <strong
                                        >{{
                                            settings.announcement.config.speed
                                        }}s</strong
                                    >
                                </label>
                                <input
                                    type="range"
                                    v-model.number="
                                        settings.announcement.config.speed
                                    "
                                    min="2"
                                    max="30"
                                    step="1"
                                    class="form-input"
                                    style="
                                        cursor: pointer;
                                        height: 10px;
                                        padding: 0;
                                    "
                                />
                                <span
                                    style="
                                        font-size: 0.75rem;
                                        color: var(--color-text-muted);
                                    "
                                >
                                    Sets transition timer for slider/fade mode,
                                    or duration factor for marquee.
                                </span>
                            </div>
                        </div>

                        <!-- Custom Colors -->
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                gap: var(--spacing-md);
                            "
                        >
                            <div class="form-group">
                                <label class="form-label"
                                    >Background Color</label
                                >
                                <div
                                    style="
                                        display: flex;
                                        gap: 0.5rem;
                                        align-items: center;
                                    "
                                >
                                    <input
                                        type="color"
                                        v-model="
                                            settings.announcement.config
                                                .background_color
                                        "
                                        style="
                                            width: 44px;
                                            height: 44px;
                                            border: 1px solid
                                                var(--color-border);
                                            border-radius: 4px;
                                            padding: 2px;
                                            cursor: pointer;
                                        "
                                    />
                                    <input
                                        type="text"
                                        v-model="
                                            settings.announcement.config
                                                .background_color
                                        "
                                        class="form-input"
                                        style="flex: 1"
                                        placeholder="#6E1F3A"
                                    />
                                </div>
                                <!-- Color Presets -->
                                <div
                                    style="
                                        display: flex;
                                        gap: var(--spacing-xs);
                                        margin-top: 6px;
                                    "
                                >
                                    <button
                                        v-for="color in [
                                            '#6E1F3A',
                                            '#493b54',
                                            '#D4AF37',
                                            '#1C1C1C',
                                            '#E53E3E',
                                        ]"
                                        :key="color"
                                        type="button"
                                        @click="
                                            settings.announcement.config.background_color =
                                                color
                                        "
                                        style="
                                            width: 20px;
                                            height: 20px;
                                            border-radius: 50%;
                                            border: 1px solid #cbd5e1;
                                            cursor: pointer;
                                        "
                                        :style="{ backgroundColor: color }"
                                        :title="color"
                                    ></button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label"
                                    >Text & Icon Color</label
                                >
                                <div
                                    style="
                                        display: flex;
                                        gap: 0.5rem;
                                        align-items: center;
                                    "
                                >
                                    <input
                                        type="color"
                                        v-model="
                                            settings.announcement.config
                                                .text_color
                                        "
                                        style="
                                            width: 44px;
                                            height: 44px;
                                            border: 1px solid
                                                var(--color-border);
                                            border-radius: 4px;
                                            padding: 2px;
                                            cursor: pointer;
                                        "
                                    />
                                    <input
                                        type="text"
                                        v-model="
                                            settings.announcement.config
                                                .text_color
                                        "
                                        class="form-input"
                                        style="flex: 1"
                                        placeholder="#FFFFFF"
                                    />
                                </div>
                                <!-- Color Presets -->
                                <div
                                    style="
                                        display: flex;
                                        gap: var(--spacing-xs);
                                        margin-top: 6px;
                                    "
                                >
                                    <button
                                        v-for="color in [
                                            '#FFFFFF',
                                            '#FFFDF9',
                                            '#D4AF37',
                                            '#1C1C1C',
                                            '#493b54',
                                        ]"
                                        :key="color"
                                        type="button"
                                        @click="
                                            settings.announcement.config.text_color =
                                                color
                                        "
                                        style="
                                            width: 20px;
                                            height: 20px;
                                            border-radius: 50%;
                                            border: 1px solid #cbd5e1;
                                            cursor: pointer;
                                        "
                                        :style="{ backgroundColor: color }"
                                        :title="color"
                                    ></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Database Announcements Table CRUD & Active/Inactive Filter -->
                    <div
                        style="
                            border-top: 1px solid var(--color-border);
                            padding-top: var(--spacing-md);
                            display: flex;
                            flex-direction: column;
                            gap: var(--spacing-md);
                        "
                    >
                        <div
                            style="
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                flex-wrap: wrap;
                                gap: 1rem;
                            "
                        >
                            <div>
                                <span
                                    class="card-header-title"
                                    style="font-size: 1.1rem; margin: 0; display: block;"
                                    >Announcement Database Table</span
                                >
                                <span style="font-size: 0.8rem; color: var(--color-text-muted);">
                                    Manage live announcement carousel slides with instant active/inactive views
                                </span>
                            </div>

                            <button
                                type="button"
                                @click="openAddModal"
                                class="btn btn--primary"
                                style="padding: 0.5rem 1rem; font-size: 0.85rem; display: flex; align-items: center; gap: 6px;"
                            >
                                <span>➕</span> Add New Announcement
                            </button>
                        </div>

                        <!-- Active / Inactive View Filter Tabs -->
                        <div style="display: flex; gap: 8px; border-bottom: 2px solid var(--color-border); padding-bottom: 8px;">
                            <button
                                type="button"
                                @click="setAnnouncementFilter('all')"
                                :style="{
                                    padding: '6px 14px',
                                    borderRadius: '20px',
                                    border: 'none',
                                    fontSize: '0.85rem',
                                    fontWeight: '600',
                                    cursor: 'pointer',
                                    backgroundColor: announcementFilter === 'all' ? '#6E1F3A' : '#f1f5f9',
                                    color: announcementFilter === 'all' ? '#ffffff' : '#64748b',
                                    transition: 'all 0.2s ease'
                                }"
                            >
                                All ({{ announcementMeta.total }})
                            </button>

                            <button
                                type="button"
                                @click="setAnnouncementFilter('active')"
                                :style="{
                                    padding: '6px 14px',
                                    borderRadius: '20px',
                                    border: 'none',
                                    fontSize: '0.85rem',
                                    fontWeight: '600',
                                    cursor: 'pointer',
                                    backgroundColor: announcementFilter === 'active' ? '#10b981' : '#f1f5f9',
                                    color: announcementFilter === 'active' ? '#ffffff' : '#64748b',
                                    transition: 'all 0.2s ease'
                                }"
                            >
                                Active View ({{ announcementMeta.active_count }})
                            </button>

                            <button
                                type="button"
                                @click="setAnnouncementFilter('inactive')"
                                :style="{
                                    padding: '6px 14px',
                                    borderRadius: '20px',
                                    border: 'none',
                                    fontSize: '0.85rem',
                                    fontWeight: '600',
                                    cursor: 'pointer',
                                    backgroundColor: announcementFilter === 'inactive' ? '#ef4444' : '#f1f5f9',
                                    color: announcementFilter === 'inactive' ? '#ffffff' : '#64748b',
                                    transition: 'all 0.2s ease'
                                }"
                            >
                                Inactive View ({{ announcementMeta.inactive_count }})
                            </button>
                        </div>

                        <!-- List of Announcement Items -->
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                gap: var(--spacing-sm);
                            "
                        >
                            <div
                                v-for="(item, idx) in announcementsList"
                                :key="item.id"
                                style="
                                    border: 1px solid var(--color-border);
                                    border-radius: 8px;
                                    padding: 12px 16px;
                                    background: #ffffff;
                                    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
                                    display: flex;
                                    flex-direction: column;
                                    gap: 8px;
                                    transition: border-color 0.2s ease;
                                "
                                :style="{ borderColor: item.is_active ? 'var(--color-border)' : '#fca5a5' }"
                            >
                                <div
                                    style="
                                        display: flex;
                                        justify-content: space-between;
                                        align-items: center;
                                        gap: var(--spacing-md);
                                        flex-wrap: wrap;
                                    "
                                >
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <!-- Active/Inactive Status Badge -->
                                        <span
                                            :style="{
                                                padding: '3px 10px',
                                                borderRadius: '12px',
                                                fontSize: '0.75rem',
                                                fontWeight: 'bold',
                                                backgroundColor: item.is_active ? '#ecfdf5' : '#fef2f2',
                                                color: item.is_active ? '#047857' : '#b91c1c',
                                                border: item.is_active ? '1px solid #a7f3d0' : '1px solid #fecaca'
                                            }"
                                        >
                                            {{ item.is_active ? '🟢 Active' : '🔴 Inactive' }}
                                        </span>

                                        <span
                                            style="
                                                font-weight: 600;
                                                color: #1e293b;
                                                font-size: 0.95rem;
                                            "
                                        >
                                            #{{ item.sort_order || (idx + 1) }} — {{ item.text }}
                                        </span>
                                    </div>

                                    <div
                                        style="
                                            display: flex;
                                            align-items: center;
                                            gap: 0.5rem;
                                        "
                                    >
                                        <!-- Quick Active Toggle Button -->
                                        <button
                                            type="button"
                                            @click="toggleAnnouncementActive(item)"
                                            :style="{
                                                padding: '4px 10px',
                                                border: '1px solid',
                                                borderColor: item.is_active ? '#fca5a5' : '#6ee7b7',
                                                background: item.is_active ? '#fff1f2' : '#ecfdf5',
                                                color: item.is_active ? '#e11d48' : '#047857',
                                                borderRadius: '6px',
                                                fontSize: '0.75rem',
                                                fontWeight: '600',
                                                cursor: 'pointer'
                                            }"
                                        >
                                            {{ item.is_active ? 'Mark Inactive' : 'Mark Active' }}
                                        </button>

                                        <!-- Edit Button -->
                                        <button
                                            type="button"
                                            @click="openEditModal(item)"
                                            style="
                                                padding: 4px 10px;
                                                border: 1px solid #cbd5e1;
                                                background: #f8fafc;
                                                color: #334155;
                                                border-radius: 6px;
                                                font-size: 0.75rem;
                                                font-weight: 600;
                                                cursor: pointer;
                                            "
                                        >
                                            ✏️ Edit
                                        </button>

                                        <!-- Delete Button -->
                                        <button
                                            type="button"
                                            @click="deleteAnnouncement(item)"
                                            style="
                                                padding: 4px 10px;
                                                border: 1px solid #fca5a5;
                                                background: #fee2e2;
                                                color: #b91c1c;
                                                border-radius: 6px;
                                                font-size: 0.75rem;
                                                font-weight: 600;
                                                cursor: pointer;
                                            "
                                        >
                                            🗑️ Delete
                                        </button>
                                    </div>
                                </div>

                                <div v-if="item.link" style="font-size: 0.8rem; color: #64748b; display: flex; align-items: center; gap: 4px;">
                                    <span>🔗 Redirect Link:</span>
                                    <code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px; color: #0f172a;">{{ item.link }}</code>
                                </div>
                            </div>

                            <div
                                v-if="announcementsList.length === 0"
                                style="
                                    text-align: center;
                                    color: var(--color-text-muted);
                                    padding: var(--spacing-lg);
                                    border: 1px dashed var(--color-border);
                                    border-radius: 8px;
                                    background: #fafafa;
                                "
                            >
                                No {{ announcementFilter !== 'all' ? announcementFilter : '' }} announcement messages found in database table. Click "Add New Announcement" to create one.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 5: Welcome Gift Modal Settings -->
                <div
                    v-if="activeTab === 'welcome_gift'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-md);
                    "
                >
                    <div
                        class="card-header-title"
                        style="margin-bottom: var(--spacing-xs); display: flex; align-items: center; justify-content: space-between;"
                    >
                        <span>🎁 Welcome Gift Modal & Diwali Reveal Configuration</span>
                        <span
                            :style="{
                                padding: '4px 12px',
                                borderRadius: '20px',
                                fontSize: '0.78rem',
                                fontWeight: 'bold',
                                backgroundColor: settings.welcome_gift.is_enabled ? '#ecfdf5' : '#fef2f2',
                                color: settings.welcome_gift.is_enabled ? '#047857' : '#b91c1c',
                                border: settings.welcome_gift.is_enabled ? '1px solid #a7f3d0' : '1px solid #fecaca'
                            }"
                        >
                            {{ settings.welcome_gift.is_enabled ? '🟢 Modal Active' : '🔴 Modal Disabled' }}
                        </span>
                    </div>

                    <!-- Master Enable/Disable Toggle Box -->
                    <div
                        style="
                            background: rgba(255, 255, 255, 0.02);
                            border: 1px solid var(--color-border);
                            border-radius: 8px;
                            padding: var(--spacing-md);
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            gap: var(--spacing-md);
                            flex-wrap: wrap;
                        "
                    >
                        <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                            <label
                                style="
                                    display: flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    color: #1e293b;
                                    font-weight: bold;
                                    cursor: pointer;
                                    user-select: none;
                                    font-size: 1.05rem;
                                "
                            >
                                <input
                                    type="checkbox"
                                    v-model="settings.welcome_gift.is_enabled"
                                    style="width: 18px; height: 18px; cursor: pointer;"
                                />
                                Enable Welcome Gift Experience
                            </label>
                            <span style="font-size: 0.8rem; color: var(--color-text-muted); margin-left: 1.6rem;">
                                Controls whether the Welcome Gift modal and festive reveal entry points appear on the storefront.
                            </span>
                        </div>
                    </div>

                    <!-- Diwali Coupon Reveal Experience Box -->
                    <div
                        style="
                            background: #FCFAF7;
                            border: 1.5px solid #C8A15A;
                            border-radius: 12px;
                            padding: var(--spacing-md);
                            display: flex;
                            flex-direction: column;
                            gap: var(--spacing-md);
                            box-shadow: 0 4px 16px rgba(200, 161, 90, 0.12);
                        "
                    >
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 1px solid rgba(200, 161, 90, 0.25); padding-bottom: 12px;">
                            <div>
                                <h4 style="margin: 0; font-family: 'Playfair Display', serif; font-size: 1.15rem; color: #6E1F3A; display: flex; align-items: center; gap: 8px;">
                                    <span>🪔</span>
                                    <span>Diwali Golden Rangoli Reveal Mode</span>
                                </h4>
                                <p style="margin: 4px 0 0 0; font-size: 0.82rem; color: #6B6B6B;">
                                    Replaces the standard box with the Diwali Golden Rangoli reveal, golden light blast, and festive floating diya.
                                </p>
                            </div>
                            <label
                                style="
                                    display: flex;
                                    align-items: center;
                                    gap: 0.5rem;
                                    color: #6E1F3A;
                                    font-weight: bold;
                                    cursor: pointer;
                                    background: rgba(200, 161, 90, 0.15);
                                    padding: 8px 16px;
                                    border-radius: 30px;
                                    border: 1px solid #C8A15A;
                                "
                            >
                                <input
                                    type="checkbox"
                                    v-model="settings.welcome_gift.diwali_reveal_enabled"
                                    style="width: 16px; height: 16px; cursor: pointer;"
                                />
                                <span>{{ settings.welcome_gift.diwali_reveal_enabled ? '✨ Diwali Reveal Active' : 'Standard Gift Box' }}</span>
                            </label>
                        </div>

                        <!-- Coupon Selector & Validation -->
                        <div class="responsive-grid-1-1" style="gap: var(--spacing-md)">
                            <div class="form-group">
                                <label class="form-label" style="font-weight: bold; color: #1e293b;">
                                    Select Coupon to Reveal *
                                </label>
                                <select
                                    v-model="settings.welcome_gift.coupon_code"
                                    class="form-input"
                                    @change="onCouponSelect"
                                    style="border-color: #C8A15A;"
                                >
                                    <option value="" disabled>-- Select Coupon from Coupon Master --</option>
                                    <option v-for="c in availableCoupons" :key="c.id" :value="c.code">
                                        {{ c.code }} — {{ c.name }} ({{ c.type === 'percentage' ? c.value + '% OFF' : (c.type === 'flat' ? '₹' + c.value + ' OFF' : 'Free Shipping') }}) {{ c.is_active ? '✓' : '⚠️ Inactive' }}
                                    </option>
                                </select>
                                <span style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 4px; display: block;">
                                    Select any active coupon configured in the system. Revalidated on save and at checkout.
                                </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="font-weight: bold; color: #1e293b;">
                                    Active Reveal Code (Uppercase) *
                                </label>
                                <input
                                    type="text"
                                    v-model="settings.welcome_gift.coupon_code"
                                    class="form-input"
                                    style="text-transform: uppercase; font-weight: bold; letter-spacing: 1.5px; border-color: #C8A15A; color: #6E1F3A;"
                                    placeholder="e.g. MSFDIWALI10"
                                    required
                                />
                            </div>
                        </div>

                        <!-- Selected Coupon Eligibility Live Breakdown -->
                        <div 
                            v-if="selectedCouponInfo"
                            style="
                                background: #ffffff;
                                border: 1px solid rgba(200, 161, 90, 0.4);
                                border-radius: 10px;
                                padding: 14px 16px;
                                display: flex;
                                flex-direction: column;
                                gap: 8px;
                            "
                        >
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <strong style="font-family: monospace; font-size: 1.05rem; color: #6E1F3A; letter-spacing: 1px;">
                                        {{ selectedCouponInfo.code }}
                                    </strong>
                                    <span style="font-size: 0.82rem; color: #555;">({{ selectedCouponInfo.name }})</span>
                                </div>
                                <span
                                    :style="{
                                        padding: '3px 10px',
                                        borderRadius: '12px',
                                        fontSize: '0.75rem',
                                        fontWeight: 'bold',
                                        backgroundColor: selectedCouponInfo.status.bg,
                                        color: selectedCouponInfo.status.color,
                                        border: '1px solid ' + selectedCouponInfo.status.color
                                    }"
                                >
                                    {{ selectedCouponInfo.status.label }}
                                </span>
                            </div>

                            <!-- Warning alert if invalid -->
                            <div 
                                v-if="!selectedCouponInfo.status.eligible"
                                style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 8px 12px; border-radius: 6px; font-size: 0.8rem;"
                            >
                                ⚠️ <strong>Eligibility Warning:</strong> This coupon is not active for customers ({{ selectedCouponInfo.status.label }}). Storefront will not reveal an invalid offer.
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px; font-size: 0.78rem; color: #555; margin-top: 4px;">
                                <div><strong>Discount:</strong> {{ selectedCouponInfo.type === 'percentage' ? selectedCouponInfo.value + '% OFF' : (selectedCouponInfo.type === 'flat' ? '₹' + selectedCouponInfo.value + ' OFF' : 'Free Shipping') }}</div>
                                <div><strong>Min. Order:</strong> {{ selectedCouponInfo.min_order_value ? '₹' + selectedCouponInfo.min_order_value : 'None' }}</div>
                                <div><strong>Max Discount:</strong> {{ selectedCouponInfo.max_discount ? '₹' + selectedCouponInfo.max_discount : 'None' }}</div>
                                <div><strong>Expires:</strong> {{ selectedCouponInfo.expires_at ? new Date(selectedCouponInfo.expires_at).toLocaleDateString() : 'Never' }}</div>
                                <div><strong>Usage:</strong> {{ selectedCouponInfo.times_used || 0 }} / {{ selectedCouponInfo.max_uses_total || '∞' }}</div>
                            </div>
                        </div>

                        <!-- Headline & Subtitle Text Config -->
                        <div class="form-group">
                            <label class="form-label" style="font-weight: bold;">
                                Discount Headline Display Text *
                            </label>
                            <input
                                type="text"
                                v-model="settings.welcome_gift.discount_text"
                                class="form-input"
                                placeholder="e.g. Enjoy 10% OFF"
                                required
                            />
                        </div>

                        <div class="responsive-grid-1-1" style="gap: var(--spacing-md)">
                            <div class="form-group">
                                <label class="form-label">Modal Main Title</label>
                                <input
                                    type="text"
                                    v-model="settings.welcome_gift.title"
                                    class="form-input"
                                    :placeholder="settings.welcome_gift.diwali_reveal_enabled ? `A Little ${festivalForm.festival_name || 'Diwali'} Magic` : 'A Special Gift Awaits You'"
                                />
                            </div>

                            <div class="form-group">
                                <label class="form-label">Modal Subtitle</label>
                                <input
                                    type="text"
                                    v-model="settings.welcome_gift.subtitle"
                                    class="form-input"
                                    :placeholder="settings.welcome_gift.diwali_reveal_enabled ? 'A festive surprise is waiting for you.' : 'Every new member deserves a warm welcome.'"
                                />
                            </div>
                        </div>

                        <!-- Shortcut to Festival Mode Icon & Text Settings -->
                        <div style="background: #FFFDF9; border: 1px solid #F1E5C6; border-radius: 8px; padding: 10px 14px; font-size: 0.8rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                            <span>
                                🎨 <strong>Festival Campaign:</strong> Active Festival: <strong>{{ festivalForm.festival_name || 'Diwali' }}</strong> • Icon: <strong>{{ festivalForm.festival_icon || 'diya' }}</strong>
                            </span>
                            <button 
                                type="button" 
                                class="btn btn--secondary btn--sm" 
                                @click="activeTab = 'festival_mode'" 
                                style="font-size: 0.75rem; padding: 4px 10px; border-radius: 6px; color: #6E1F3A; font-weight: 600;"
                            >
                                Customize Icon & Floating Texts in Festival Mode →
                            </button>
                        </div>
                    </div>

                    <!-- Live Interactive Card Preview -->
                    <div style="margin-top: var(--spacing-sm);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <label class="form-label" style="font-weight: bold; margin: 0;">
                                ✨ Live Storefront Experience Preview
                            </label>
                            <button
                                type="button"
                                @click="adminPreviewRevealed = !adminPreviewRevealed"
                                style="
                                    background: #6E1F3A;
                                    color: #FFFFFF;
                                    border: none;
                                    padding: 6px 14px;
                                    border-radius: 20px;
                                    font-size: 0.78rem;
                                    cursor: pointer;
                                    font-weight: 600;
                                "
                            >
                                {{ adminPreviewRevealed ? '↺ Reset Preview' : '✨ Test Reveal Action' }}
                            </button>
                        </div>

                        <div
                            style="
                                border: 1.5px solid rgba(200, 161, 90, 0.4);
                                border-radius: 20px;
                                padding: 28px 24px;
                                background: #FCFAF7;
                                max-width: 440px;
                                margin: 0 auto;
                                text-align: center;
                                box-shadow: 0 12px 36px rgba(0,0,0,0.08);
                                position: relative;
                            "
                        >
                            <!-- Festival Theme Preview -->
                            <template v-if="settings.welcome_gift.diwali_reveal_enabled">
                                <div style="font-size: 0.7rem; font-weight: 700; color: #C8A15A; letter-spacing: 2px; text-transform: uppercase;">
                                    {{ festivalForm.revealed_festive_tag || `✦ ${(festivalForm.festival_name || 'DIWALI').toUpperCase()} FESTIVE SURPRISE ✦` }}
                                </div>
                                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.45rem; color: #6E1F3A; margin: 6px 0 6px 0;">
                                    {{ settings.welcome_gift.title || `A Little ${festivalForm.festival_name || 'Diwali'} Magic` }}
                                </h3>
                                <p style="font-size: 0.82rem; color: #6B6B6B; margin: 0 0 18px 0;">
                                    {{ settings.welcome_gift.subtitle || 'A festive surprise is waiting for you.' }}
                                </p>

                                <!-- Unrevealed State -->
                                <div v-if="!adminPreviewRevealed" style="display: flex; flex-direction: column; align-items: center; gap: 14px;">
                                    <!-- Miniature SVG Rangoli preview -->
                                    <div style="width: 110px; height: 110px; border-radius: 50%; background: radial-gradient(circle, rgba(200, 161, 90, 0.25) 0%, transparent 70%); display: flex; align-items: center; justify-content: center; border: 1px dashed #C8A15A;">
                                        <FestiveIcon :name="festivalForm.festival_icon || 'diya'" size="constant" />
                                    </div>
                                    <button 
                                        type="button" 
                                        @click="adminPreviewRevealed = true"
                                        style="
                                            background: #6E1F3A;
                                            color: #FCFAF7;
                                            border: none;
                                            padding: 12px 28px;
                                            border-radius: 30px;
                                            font-weight: 600;
                                            font-size: 0.88rem;
                                            letter-spacing: 0.5px;
                                            cursor: pointer;
                                            box-shadow: 0 6px 18px rgba(110, 31, 58, 0.35);
                                        "
                                    >
                                        REVEAL MY OFFER ✨
                                    </button>
                                </div>

                                <!-- Revealed State -->
                                <div v-else style="background: #ffffff; border: 1.5px dashed #C8A15A; border-radius: 14px; padding: 18px; animation: modalRise 400ms ease;">
                                    <div style="width: 32px; height: 32px; margin: 0 auto 6px; display: flex; align-items: center; justify-content: center;">
                                        <FestiveIcon :name="festivalForm.festival_icon || 'diya'" size="revealed" />
                                    </div>
                                    <div style="font-size: 0.65rem; font-weight: bold; color: #C8A15A; letter-spacing: 1px; text-transform: uppercase;">
                                        {{ festivalForm.voucher_badge_text || `${(festivalForm.festival_name || 'DIWALI').toUpperCase()} SPECIAL` }}
                                    </div>
                                    <h4 style="font-family: 'Playfair Display', serif; font-size: 1.15rem; margin: 6px 0; color: #6E1F3A;">
                                        🎉 {{ settings.welcome_gift.discount_text || 'Enjoy 10% OFF' }}
                                    </h4>
                                    <div style="background: #FCFAF7; border: 1px solid #EAE3D9; border-radius: 8px; padding: 6px 12px; margin: 8px 0; display: inline-flex; align-items: center; gap: 8px;">
                                        <span style="font-size: 0.72rem; color: #6B6B6B;">CODE:</span>
                                        <strong style="font-family: monospace; font-size: 1.05rem; color: #111111; letter-spacing: 1.5px;">{{ settings.welcome_gift.coupon_code || 'MSFDIWALI10' }}</strong>
                                    </div>
                                    <div style="display: flex; gap: 8px; justify-content: center; margin-top: 10px;">
                                        <span style="background: #6E1F3A; color: #fff; padding: 8px 16px; border-radius: 20px; font-size: 0.78rem; font-weight: 600;">SHOP NOW ➔</span>
                                    </div>
                                </div>
                            </template>

                            <!-- Standard Box Preview -->
                            <template v-else>
                                <div style="font-size: 0.7rem; font-weight: 700; color: #C8A15A; letter-spacing: 1.5px; text-transform: uppercase;">
                                    EXCLUSIVE MEMBER PERK
                                </div>
                                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.35rem; color: #2D2D2D; margin: 4px 0 6px 0;">
                                    {{ settings.welcome_gift.title || 'A Special Gift Awaits You' }}
                                </h3>
                                <p style="font-size: 0.8rem; color: #6B6B6B; margin: 0 0 16px 0;">
                                    {{ settings.welcome_gift.subtitle || 'Every new member deserves a warm welcome.' }}
                                </p>
                                <div style="background: #ffffff; border: 1.5px dashed #C8A15A; border-radius: 12px; padding: 14px;">
                                    <div style="font-size: 0.65rem; font-weight: bold; color: #C8A15A; letter-spacing: 1px;">WELCOME GIFT</div>
                                    <h4 style="font-size: 1.05rem; margin: 4px 0; color: #2D2D2D;">🎉 {{ settings.welcome_gift.discount_text || 'Enjoy 10% OFF' }}</h4>
                                    <div style="background: #111111; color: #C8A15A; display: inline-block; padding: 6px 14px; border-radius: 8px; font-weight: bold; font-size: 0.9rem; margin-top: 6px; letter-spacing: 1px;">
                                        CODE: {{ settings.welcome_gift.coupon_code || 'WELCOME10' }}
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Add / Edit Announcement Modal -->
                <div
                    v-if="modal.isOpen"
                    style="
                        position: fixed;
                        inset: 0;
                        background: rgba(15, 23, 42, 0.6);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        z-index: 9999;
                        padding: 16px;
                    "
                    @click.self="modal.isOpen = false"
                >
                    <div
                        style="
                            background: #ffffff;
                            border-radius: 14px;
                            width: 100%;
                            max-width: 500px;
                            max-height: calc(100vh - 40px);
                            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                            display: flex;
                            flex-direction: column;
                            overflow: hidden;
                        "
                    >
                        <!-- Header -->
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; flex-shrink: 0; background: #ffffff;">
                            <h3 style="margin: 0; font-family: 'Playfair Display', serif; color: #6E1F3A; font-size: 1.25rem;">
                                {{ modal.isEditing ? '✏️ Edit Announcement' : '➕ New Announcement' }}
                            </h3>
                            <button
                                type="button"
                                @click="modal.isOpen = false"
                                style="border: none; background: transparent; font-size: 1.2rem; cursor: pointer; color: #64748b; padding: 4px;"
                            >
                                ✕
                            </button>
                        </div>

                        <!-- Body & Footer inside Form -->
                        <form @submit.prevent="submitModal" style="display: flex; flex-direction: column; flex: 1 1 auto; overflow: hidden; margin: 0;">
                            <div style="padding: 18px 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; flex: 1; scrollbar-width: thin;">
                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Announcement Text *</label>
                                    <textarea
                                        v-model="modal.form.text"
                                        class="form-input"
                                        rows="3"
                                        placeholder="e.g. 🚚 Free Shipping on Orders Above ₹1999"
                                        required
                                        style="width: 100%; font-family: 'Poppins', sans-serif;"
                                    ></textarea>
                                </div>

                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Redirect Link (Optional)</label>
                                    <input
                                        type="text"
                                        v-model="modal.form.link"
                                        class="form-input"
                                        placeholder="e.g. /shop or /categories/sarees"
                                    />
                                </div>

                                <div style="display: flex; gap: 16px; align-items: center;">
                                    <div class="form-group" style="margin: 0; flex: 1;">
                                        <label class="form-label" style="font-weight: bold;">Sort Order</label>
                                        <input
                                            type="number"
                                            v-model.number="modal.form.sort_order"
                                            class="form-input"
                                            placeholder="0"
                                        />
                                    </div>

                                    <div class="form-group" style="margin: 0; flex: 1; display: flex; flex-direction: column; justify-content: flex-end;">
                                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 10px 0;">
                                            <input type="checkbox" v-model="modal.form.is_active" />
                                            <span style="font-weight: bold; color: #1e293b;">Active Status</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #e2e8f0; padding: 12px 20px; background: #FAF8F5; flex-shrink: 0;">
                                <button
                                    type="button"
                                    @click="modal.isOpen = false"
                                    class="btn btn--secondary"
                                    style="padding: 0.5rem 1rem;"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    class="btn btn--primary"
                                    :disabled="modal.submitting"
                                    style="padding: 0.5rem 1.25rem; background: #6E1F3A; color: #ffffff;"
                                >
                                    {{ modal.submitting ? 'Saving...' : (modal.isEditing ? 'Update Announcement' : 'Create Announcement') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Section Badge Add / Edit Modal -->
                <div
                    v-if="badgeModal.isOpen"
                    style="
                        position: fixed;
                        inset: 0;
                        background: rgba(15, 23, 42, 0.6);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        z-index: 9999;
                        padding: 16px;
                    "
                    @click.self="badgeModal.isOpen = false"
                >
                    <div
                        style="
                            background: #ffffff;
                            border-radius: 14px;
                            width: 100%;
                            max-width: 500px;
                            max-height: calc(100vh - 40px);
                            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                            display: flex;
                            flex-direction: column;
                            overflow: hidden;
                        "
                    >
                        <!-- Header -->
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; flex-shrink: 0; background: #ffffff;">
                            <h3 style="margin: 0; font-family: 'Playfair Display', serif; color: #6E1F3A; font-size: 1.25rem;">
                                {{ badgeModal.isEditing ? '✏️ Edit Section Badge' : '➕ New Section Badge' }}
                            </h3>
                            <button
                                type="button"
                                @click="badgeModal.isOpen = false"
                                style="border: none; background: transparent; font-size: 1.2rem; cursor: pointer; color: #64748b; padding: 4px;"
                            >
                                ✕
                            </button>
                        </div>

                        <!-- Body & Footer inside Form -->
                        <form @submit.prevent="submitBadgeModal" style="display: flex; flex-direction: column; flex: 1 1 auto; overflow: hidden; margin: 0;">
                            <div style="padding: 18px 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; flex: 1; scrollbar-width: thin;">
                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Badge / Tab Title *</label>
                                    <input
                                        type="text"
                                        v-model="badgeModal.form.title"
                                        class="form-input"
                                        placeholder="e.g. Mirror Work, Velvet Edit, Bridal Special"
                                        required
                                    />
                                </div>

                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Filter Behavior *</label>
                                    <select v-model="badgeModal.form.filter_type" class="form-input">
                                        <option value="badge">🏷️ Custom Assigned Badge / Tag Match</option>
                                        <option value="new_arrival">⚡ Auto New Arrivals Filter</option>
                                        <option value="bestseller">🏆 Auto Best Sellers Filter</option>
                                        <option value="featured">✨ Auto Trending Filter</option>
                                    </select>
                                </div>

                                <div v-if="badgeModal.form.filter_type === 'badge'" class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Product Tag / Occasion Match Key</label>
                                    <input
                                        type="text"
                                        v-model="badgeModal.form.badge_key"
                                        class="form-input"
                                        placeholder="Leave blank to match Badge Title automatically"
                                    />
                                    <span style="font-size: 0.75rem; color: var(--color-text-muted);">
                                        Products assigned this tag or badge name will appear under this tab.
                                    </span>
                                </div>

                                <div style="display: gap: 16px; align-items: center; display: flex;">
                                    <div class="form-group" style="margin: 0; flex: 1;">
                                        <label class="form-label" style="font-weight: bold;">Sort Order</label>
                                        <input
                                            type="number"
                                            v-model.number="badgeModal.form.sort_order"
                                            class="form-input"
                                            placeholder="1"
                                        />
                                    </div>

                                    <div class="form-group" style="margin: 0; flex: 1; display: flex; flex-direction: column; justify-content: flex-end;">
                                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 10px 0;">
                                            <input type="checkbox" v-model="badgeModal.form.is_active" />
                                            <span style="font-weight: bold; color: #1e293b;">Active Status</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #e2e8f0; padding: 12px 20px; background: #FAF8F5; flex-shrink: 0;">
                                <button
                                    type="button"
                                    @click="badgeModal.isOpen = false"
                                    class="btn btn--secondary"
                                    style="padding: 0.5rem 1rem;"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    class="btn btn--primary"
                                    :disabled="badgeModal.submitting"
                                    style="padding: 0.5rem 1.25rem; background: #6E1F3A; color: #ffffff;"
                                >
                                    {{ badgeModal.submitting ? 'Saving...' : (badgeModal.isEditing ? 'Update Badge' : 'Create Badge') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Occasion Add / Edit Modal -->
                <div
                    v-if="occasionModal.isOpen"
                    style="
                        position: fixed;
                        inset: 0;
                        background: rgba(15, 23, 42, 0.6);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        z-index: 9999;
                        padding: 16px;
                    "
                    @click.self="occasionModal.isOpen = false"
                >
                    <div
                        style="
                            background: #ffffff;
                            border-radius: 14px;
                            width: 100%;
                            max-width: 520px;
                            max-height: calc(100vh - 40px);
                            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                            display: flex;
                            flex-direction: column;
                            overflow: hidden;
                        "
                    >
                        <!-- Header -->
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; flex-shrink: 0; background: #ffffff;">
                            <h3 style="margin: 0; font-family: 'Playfair Display', serif; color: #6E1F3A; font-size: 1.25rem;">
                                {{ occasionModal.isEditing ? '✏️ Edit Occasion Category' : '➕ New Occasion Category' }}
                            </h3>
                            <button
                                type="button"
                                @click="occasionModal.isOpen = false"
                                style="border: none; background: transparent; font-size: 1.2rem; cursor: pointer; color: #64748b; padding: 4px;"
                            >
                                ✕
                            </button>
                        </div>

                        <!-- Body & Footer inside Form -->
                        <form @submit.prevent="submitOccasionModal" style="display: flex; flex-direction: column; flex: 1 1 auto; overflow: hidden; margin: 0;">
                            <div style="padding: 18px 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; flex: 1; scrollbar-width: thin;">
                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Occasion Name *</label>
                                    <input
                                        type="text"
                                        v-model="occasionModal.form.name"
                                        class="form-input"
                                        placeholder="e.g. Bridal, Wedding Guest, Festive Wear, Reception Special"
                                        required
                                    />
                                </div>

                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Subtitle / Tagline</label>
                                    <input
                                        type="text"
                                        v-model="occasionModal.form.subtitle"
                                        class="form-input"
                                        placeholder="e.g. Royal heavy work & bridal stretchable blouses"
                                    />
                                </div>

                                <!-- Image Upload & Preset Selector -->
                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold; margin-bottom: 6px; display: block;">
                                        Occasion Image
                                    </label>
                                    
                                    <!-- Upload Box & Current Preview -->
                                    <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 12px; background: #faf8f5; border: 1px dashed #d1c7bd; border-radius: 10px; padding: 12px;">
                                        <div style="position: relative; width: 70px; height: 85px; flex-shrink: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                            <img 
                                                v-if="occasionModal.form.image_url" 
                                                :src="occasionModal.form.image_url" 
                                                alt="Preview" 
                                                style="width: 100%; height: 100%; object-fit: cover;" 
                                            />
                                            <span v-else style="font-size: 1.5rem; color: #94a3b8;">🖼️</span>
                                        </div>
                                        <div style="flex: 1;">
                                            <input 
                                                type="file" 
                                                ref="occasionImageInput" 
                                                accept="image/png,image/jpeg,image/jpg,image/webp,image/avif" 
                                                style="display: none;" 
                                                @change="handleOccasionImageUpload" 
                                            />
                                            <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                                <button 
                                                    type="button" 
                                                    class="btn btn--secondary btn--sm" 
                                                    :disabled="uploadingOccasionImage"
                                                    @click="$refs.occasionImageInput.click()"
                                                    style="padding: 6px 14px; font-size: 0.82rem; background: #ffffff; cursor: pointer;"
                                                >
                                                    {{ uploadingOccasionImage ? '⏳ Uploading...' : '📁 Upload Image from PC' }}
                                                </button>
                                                <span v-if="uploadingOccasionImage" style="font-size: 0.75rem; color: #B68D40; font-weight: 600;">
                                                    Optimizing to WebP...
                                                </span>
                                            </div>
                                            <div style="font-size: 0.72rem; color: #64748b; margin-top: 6px;">
                                                JPG, PNG, WebP (up to 30MB). Auto-compressed into lightweight WebP.
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Preset Quick Picker -->
                                    <div style="margin-bottom: 8px;">
                                        <span style="font-size: 0.75rem; font-weight: 600; color: #64748b; margin-bottom: 6px; display: block;">
                                            Or pick from preset occasion themes:
                                        </span>
                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                            <div
                                                v-for="img in presetOccasionImages"
                                                :key="img.url"
                                                @click="occasionModal.form.image_url = img.url"
                                                :style="{
                                                    cursor: 'pointer',
                                                    padding: '4px',
                                                    borderRadius: '8px',
                                                    border: occasionModal.form.image_url === img.url ? '2px solid #6E1F3A' : '1px solid #e2e8f0',
                                                    background: occasionModal.form.image_url === img.url ? '#fdf2f4' : '#ffffff',
                                                    display: 'flex',
                                                    flexDirection: 'column',
                                                    alignItems: 'center',
                                                    gap: '3px',
                                                    width: '58px',
                                                    transition: 'all 0.15s ease'
                                                }"
                                            >
                                                <img :src="img.url" style="width: 46px; height: 46px; object-fit: cover; border-radius: 4px;" />
                                                <span style="font-size: 0.65rem; color: #475569; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 50px;">
                                                    {{ img.label }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Direct URL input fallback -->
                                    <div style="margin-top: 6px;">
                                        <input
                                            type="text"
                                            v-model="occasionModal.form.image_url"
                                            class="form-input"
                                            style="font-size: 0.8rem; padding: 6px 10px;"
                                            placeholder="Image URL (e.g. /storage/occasions/... or /asset/occasion/...)"
                                        />
                                    </div>
                                </div>

                                <div style="display: flex; gap: 16px; align-items: center;">
                                    <div class="form-group" style="margin: 0; flex: 1;">
                                        <label class="form-label" style="font-weight: bold;">Sort Order</label>
                                        <input
                                            type="number"
                                            v-model.number="occasionModal.form.sort_order"
                                            class="form-input"
                                            placeholder="1"
                                        />
                                    </div>

                                    <div class="form-group" style="margin: 0; flex: 1; display: flex; flex-direction: column; justify-content: flex-end;">
                                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 10px 0;">
                                            <input type="checkbox" v-model="occasionModal.form.is_active" />
                                            <span style="font-weight: bold; color: #1e293b;">Active Status</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #e2e8f0; padding: 12px 20px; background: #FAF8F5; flex-shrink: 0;">
                                <button
                                    type="button"
                                    @click="occasionModal.isOpen = false"
                                    class="btn btn--secondary"
                                    style="padding: 0.5rem 1rem;"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    class="btn btn--primary"
                                    :disabled="occasionModal.submitting"
                                    style="padding: 0.5rem 1.25rem; background: #6E1F3A; color: #ffffff;"
                                >
                                    {{ occasionModal.submitting ? 'Saving...' : (occasionModal.isEditing ? 'Update Occasion' : 'Create Occasion') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tab 6: Product Reviews Settings -->
                <div
                    v-if="activeTab === 'reviews'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-md);
                    "
                >
                    <div
                        class="card-header-title"
                        style="margin-bottom: var(--spacing-xs)"
                    >
                        Product Review & Rating Controls
                    </div>

                    <!-- Eligibility Section -->
                    <div style="font-weight: bold; color: #6E1F3A; font-size: 1.05rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0.5rem; margin-top: 0.5rem;">
                        Eligibility & Purchase Enforcement
                    </div>

                    <div class="responsive-grid-1-1" style="gap: var(--spacing-md)">
                        <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--color-border); border-radius: 8px; padding: var(--spacing-md); display: flex; flex-direction: column; gap: 0.25rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; color: #1e293b; font-weight: bold; cursor: pointer;">
                                <input type="checkbox" v-model="settings.reviews.login_required" style="width: 18px; height: 18px;" />
                                Require Customer Login
                            </label>
                            <span style="font-size: 0.75rem; color: var(--color-text-muted);">Guest users cannot submit reviews.</span>
                        </div>

                        <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--color-border); border-radius: 8px; padding: var(--spacing-md); display: flex; flex-direction: column; gap: 0.25rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; color: #1e293b; font-weight: bold; cursor: pointer;">
                                <input type="checkbox" v-model="settings.reviews.verified_purchase_required" style="width: 18px; height: 18px;" />
                                Require Verified Purchase
                            </label>
                            <span style="font-size: 0.75rem; color: var(--color-text-muted);">Customer must have purchased the specific product in an order.</span>
                        </div>

                        <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--color-border); border-radius: 8px; padding: var(--spacing-md); display: flex; flex-direction: column; gap: 0.25rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; color: #1e293b; font-weight: bold; cursor: pointer;">
                                <input type="checkbox" v-model="settings.reviews.delivered_order_required" style="width: 18px; height: 18px;" />
                                Require Delivered Order
                            </label>
                            <span style="font-size: 0.75rem; color: var(--color-text-muted);">Order must be marked as delivered before review submission.</span>
                        </div>

                        <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--color-border); border-radius: 8px; padding: var(--spacing-md); display: flex; flex-direction: column; gap: 0.25rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; color: #1e293b; font-weight: bold; cursor: pointer;">
                                <input type="checkbox" v-model="settings.reviews.one_review_per_product" style="width: 18px; height: 18px;" />
                                One Review Per Customer
                            </label>
                            <span style="font-size: 0.75rem; color: var(--color-text-muted);">Restrict each customer to one review per product.</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="font-weight: bold;">Review Window (Days)</label>
                        <select v-model.number="settings.reviews.review_window_days" class="form-input">
                            <option :value="0">No Restriction (Unlimited)</option>
                            <option :value="7">7 Days after delivery</option>
                            <option :value="15">15 Days after delivery</option>
                            <option :value="30">30 Days after delivery</option>
                            <option :value="60">60 Days after delivery</option>
                        </select>
                    </div>

                    <!-- Moderation & Photo Limits -->
                    <div style="font-weight: bold; color: #6E1F3A; font-size: 1.05rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0.5rem; margin-top: 1rem;">
                        Moderation & Photos
                    </div>

                    <div class="responsive-grid-1-1" style="gap: var(--spacing-md)">
                        <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--color-border); border-radius: 8px; padding: var(--spacing-md); display: flex; flex-direction: column; gap: 0.25rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; color: #1e293b; font-weight: bold; cursor: pointer;">
                                <input type="checkbox" v-model="settings.reviews.admin_approval_required" style="width: 18px; height: 18px;" />
                                Require Admin Approval (Moderation)
                            </label>
                            <span style="font-size: 0.75rem; color: var(--color-text-muted);">New reviews enter pending queue until approved by admin.</span>
                        </div>

                        <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--color-border); border-radius: 8px; padding: var(--spacing-md); display: flex; flex-direction: column; gap: 0.25rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; color: #1e293b; font-weight: bold; cursor: pointer;">
                                <input type="checkbox" v-model="settings.reviews.customer_images_allowed" style="width: 18px; height: 18px;" />
                                Allow Customer Photos
                            </label>
                            <span style="font-size: 0.75rem; color: var(--color-text-muted);">Customers can attach compressed photos to reviews.</span>
                        </div>
                    </div>
                </div>

                <!-- TAB 8: THE MAYA SREE EDIT SECTION BADGES DATABASE TABLE -->
                <div v-if="activeTab === 'edit_badges'" style="min-width: 0; max-width: 100%; overflow: hidden;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: var(--spacing-md);">
                        <div>
                            <div class="card-header-title" style="margin-bottom: var(--spacing-xs)">
                                ✨ "The Maya Sree Edit" Section Badges Database Table
                            </div>
                            <p style="color: var(--color-text-muted); font-size: 0.85rem; margin: 0; line-height: 1.5;">
                                Database table for collection badge tabs shown on the storefront homepage under <strong>"The Maya Sree Edit"</strong>. Create badges, reorder tabs, toggle active status, and assign badges to products.
                            </p>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button
                                type="button"
                                @click="openAddBadgeModal"
                                class="btn btn--primary"
                                style="padding: 0.5rem 1rem; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; background: #6E1F3A; color: #ffffff;"
                            >
                                <span>➕</span> Add New Badge Tab
                            </button>
                        </div>
                    </div>

                    <!-- Live Storefront Pills Preview Strip -->
                    <div style="background: #FFFDF9; border: 1px solid #EADBCE; border-radius: 12px; padding: 14px 18px; margin-bottom: 1.25rem; width: 100%; max-width: 100%; overflow: hidden;">
                        <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #B68D40; margin-bottom: 8px;">
                            👁️ Live Storefront Tab Bar Preview (Active Badges: {{ sectionBadgeMeta.active_count }})
                        </div>
                        <div style="display: flex; gap: 8px; overflow-x: auto; width: 100%; max-width: 100%; padding-bottom: 6px; scrollbar-width: thin;">
                            <span
                                v-for="(b, idx) in activeBadgesPreview"
                                :key="b.id"
                                :style="{
                                    padding: '6px 16px',
                                    borderRadius: '24px',
                                    fontSize: '0.85rem',
                                    fontWeight: '600',
                                    whiteSpace: 'nowrap',
                                    background: idx === 0 ? '#6E1F3A' : '#ffffff',
                                    color: idx === 0 ? '#ffffff' : '#334155',
                                    border: idx === 0 ? '1px solid #6E1F3A' : '1px solid #E2E8F0',
                                    boxShadow: idx === 0 ? '0 2px 8px rgba(110,31,58,0.25)' : 'none'
                                }"
                            >
                                {{ b.title }}
                            </span>
                        </div>
                    </div>

                    <!-- Active / Inactive Filter View Tabs -->
                    <div style="display: flex; gap: 8px; border-bottom: 2px solid var(--color-border); padding-bottom: 8px; margin-bottom: 1rem; overflow-x: auto; max-width: 100%;">
                        <button
                            type="button"
                            @click="setBadgeFilter('all')"
                            :style="{
                                padding: '6px 14px',
                                borderRadius: '20px',
                                border: 'none',
                                fontSize: '0.85rem',
                                fontWeight: '600',
                                cursor: 'pointer',
                                backgroundColor: badgeFilter === 'all' ? '#6E1F3A' : '#f1f5f9',
                                color: badgeFilter === 'all' ? '#ffffff' : '#64748b',
                                transition: 'all 0.2s ease'
                            }"
                        >
                            All ({{ sectionBadgeMeta.total }})
                        </button>

                        <button
                            type="button"
                            @click="setBadgeFilter('active')"
                            :style="{
                                padding: '6px 14px',
                                borderRadius: '20px',
                                border: 'none',
                                fontSize: '0.85rem',
                                fontWeight: '600',
                                cursor: 'pointer',
                                backgroundColor: badgeFilter === 'active' ? '#10b981' : '#f1f5f9',
                                color: badgeFilter === 'active' ? '#ffffff' : '#64748b',
                                transition: 'all 0.2s ease'
                            }"
                        >
                            Active View ({{ sectionBadgeMeta.active_count }})
                        </button>

                        <button
                            type="button"
                            @click="setBadgeFilter('inactive')"
                            :style="{
                                padding: '6px 14px',
                                borderRadius: '20px',
                                border: 'none',
                                fontSize: '0.85rem',
                                fontWeight: '600',
                                cursor: 'pointer',
                                backgroundColor: badgeFilter === 'inactive' ? '#ef4444' : '#f1f5f9',
                                color: badgeFilter === 'inactive' ? '#ffffff' : '#64748b',
                                transition: 'all 0.2s ease'
                            }"
                        >
                            Inactive View ({{ sectionBadgeMeta.inactive_count }})
                        </button>
                    </div>

                    <!-- Badges Database Table -->
                    <div style="background: #ffffff; border: 1px solid var(--color-border); border-radius: 10px; overflow-x: auto; width: 100%; max-width: 100%; margin-bottom: var(--spacing-md); scrollbar-width: thin;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; min-width: 680px;">
                            <thead>
                                <tr style="background: #FAF8F5; border-bottom: 1px solid var(--color-border); text-align: left;">
                                    <th style="padding: 12px 14px; width: 45px;">#</th>
                                    <th style="padding: 12px 14px;">Badge / Tab Title</th>
                                    <th style="padding: 12px 14px;">Filter Behavior</th>
                                    <th style="padding: 12px 14px;">Product Tag Key</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 90px;">Status</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 80px;">Toggle</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 100px;">Order</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr 
                                    v-for="(badge, index) in sectionBadgesList" 
                                    :key="badge.id"
                                    style="border-bottom: 1px solid #f1e9df; transition: background 0.15s ease;"
                                    :style="{ background: badge.is_active ? '#ffffff' : '#fafafa' }"
                                >
                                    <td style="padding: 12px 14px; font-weight: bold; color: var(--color-text-muted);">
                                        {{ index + 1 }}
                                    </td>
                                    <td style="padding: 12px 14px;">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span 
                                                style="padding: 3px 10px; border-radius: 16px; font-size: 0.8rem; font-weight: 600; border: 1px solid #e2e8f0; background: #FAF8F5; color: #6E1F3A;"
                                            >
                                                {{ badge.title }}
                                            </span>
                                        </div>
                                    </td>
                                    <td style="padding: 12px 14px;">
                                        <span v-if="badge.filter_type === 'new_arrival'" class="badge" style="background: rgba(16, 185, 129, 0.1); color: #059669; font-size: 0.75rem;">
                                            ⚡ Auto New Arrivals
                                        </span>
                                        <span v-else-if="badge.filter_type === 'bestseller'" class="badge" style="background: rgba(245, 158, 11, 0.1); color: #d97706; font-size: 0.75rem;">
                                            🏆 Auto Best Sellers
                                        </span>
                                        <span v-else-if="badge.filter_type === 'featured'" class="badge" style="background: rgba(99, 102, 241, 0.1); color: #4f46e5; font-size: 0.75rem;">
                                            ✨ Auto Trending
                                        </span>
                                        <span v-else class="badge" style="background: rgba(110, 31, 58, 0.08); color: #6E1F3A; font-size: 0.75rem;">
                                            🏷️ Assigned Product Badge
                                        </span>
                                    </td>
                                    <td style="padding: 12px 14px; color: var(--color-text-muted); font-size: 0.82rem;">
                                        {{ badge.badge_key || badge.title }}
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <span :class="['badge', badge.is_active ? 'badge--success' : 'badge--secondary']" style="font-size: 0.75rem;">
                                            {{ badge.is_active ? '🟢 Active' : '⚪ Inactive' }}
                                        </span>
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <input 
                                            type="checkbox" 
                                            :checked="badge.is_active" 
                                            @change="toggleSectionBadgeActive(badge)"
                                            style="width: 18px; height: 18px; cursor: pointer;" 
                                            title="Toggle Status"
                                        />
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <div style="display: flex; gap: 4px; justify-content: center;">
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                :disabled="index === 0" 
                                                @click="moveSectionBadge(index, -1)"
                                                title="Move Up"
                                            >
                                                ▲
                                            </button>
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                :disabled="index === sectionBadgesList.length - 1" 
                                                @click="moveSectionBadge(index, 1)"
                                                title="Move Down"
                                            >
                                                ▼
                                            </button>
                                        </div>
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <div style="display: flex; gap: 6px; justify-content: center;">
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                @click="openEditBadgeModal(badge)"
                                                title="Edit Badge"
                                            >
                                                ✏️
                                            </button>
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; color: #e11d48; border-color: rgba(225,29,72,0.3); font-size: 0.75rem;" 
                                                @click="deleteSectionBadge(badge)" 
                                                title="Delete Badge"
                                            >
                                                🗑️
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="sectionBadgesList.length === 0">
                                    <td colspan="8" style="text-align: center; padding: 2.5rem; color: var(--color-text-muted);">
                                        No section badges found in this view.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 9: SHOP BY OCCASIONS DATABASE TABLE -->
                <div v-if="activeTab === 'occasions'" style="min-width: 0; max-width: 100%; overflow: hidden;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: var(--spacing-md);">
                        <div>
                            <div class="card-header-title" style="margin-bottom: var(--spacing-xs)">
                                🎉 "Shop by Occasion" Database Table
                            </div>
                            <p style="color: var(--color-text-muted); font-size: 0.85rem; margin: 0; line-height: 1.5;">
                                Manage occasion categories displayed on the storefront homepage and used in the <strong>Product Form</strong>. Add new occasions, edit images and taglines, reorder, and toggle active visibility.
                            </p>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button
                                type="button"
                                @click="openAddOccasionModal"
                                class="btn btn--primary"
                                style="padding: 0.5rem 1rem; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; background: #6E1F3A; color: #ffffff;"
                            >
                                <span>➕</span> Add New Occasion
                            </button>
                        </div>
                    </div>

                    <!-- Live Storefront Occasions Strip Preview -->
                    <div style="background: #FFFDF9; border: 1px solid #EADBCE; border-radius: 12px; padding: 14px 18px; margin-bottom: 1.25rem; width: 100%; max-width: 100%; overflow: hidden;">
                        <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #B68D40; margin-bottom: 10px;">
                            👁️ Live Storefront Cards Preview (Active Occasions: {{ occasionMeta.active_count }})
                        </div>
                        <div style="display: flex; gap: 12px; overflow-x: auto; width: 100%; max-width: 100%; padding-bottom: 8px; scrollbar-width: thin;">
                            <div
                                v-for="occ in activeOccasionsPreview"
                                :key="occ.id"
                                style="
                                    flex: 0 0 130px;
                                    background: #ffffff;
                                    border: 1px solid #e2e8f0;
                                    border-radius: 10px;
                                    overflow: hidden;
                                    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
                                    display: flex;
                                    flex-direction: column;
                                "
                            >
                                <img
                                    :src="occ.image_url || '/asset/occasion/wedding-Collection.png'"
                                    :alt="occ.name"
                                    style="width: 100%; height: 90px; object-fit: cover;"
                                />
                                <div style="padding: 8px; text-align: center;">
                                    <div style="font-size: 0.8rem; font-weight: 700; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ occ.name }}
                                    </div>
                                    <div style="font-size: 0.65rem; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px;">
                                        {{ occ.subtitle || 'Shop collection' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active / Inactive Filter View Tabs -->
                    <div style="display: flex; gap: 8px; border-bottom: 2px solid var(--color-border); padding-bottom: 8px; margin-bottom: 1rem; overflow-x: auto; max-width: 100%;">
                        <button
                            type="button"
                            @click="setOccasionFilter('all')"
                            :style="{
                                padding: '6px 14px',
                                borderRadius: '20px',
                                border: 'none',
                                fontSize: '0.85rem',
                                fontWeight: '600',
                                cursor: 'pointer',
                                backgroundColor: occasionFilter === 'all' ? '#6E1F3A' : '#f1f5f9',
                                color: occasionFilter === 'all' ? '#ffffff' : '#64748b',
                                transition: 'all 0.2s ease'
                            }"
                        >
                            All ({{ occasionMeta.total }})
                        </button>

                        <button
                            type="button"
                            @click="setOccasionFilter('active')"
                            :style="{
                                padding: '6px 14px',
                                borderRadius: '20px',
                                border: 'none',
                                fontSize: '0.85rem',
                                fontWeight: '600',
                                cursor: 'pointer',
                                backgroundColor: occasionFilter === 'active' ? '#10b981' : '#f1f5f9',
                                color: occasionFilter === 'active' ? '#ffffff' : '#64748b',
                                transition: 'all 0.2s ease'
                            }"
                        >
                            Active View ({{ occasionMeta.active_count }})
                        </button>

                        <button
                            type="button"
                            @click="setOccasionFilter('inactive')"
                            :style="{
                                padding: '6px 14px',
                                borderRadius: '20px',
                                border: 'none',
                                fontSize: '0.85rem',
                                fontWeight: '600',
                                cursor: 'pointer',
                                backgroundColor: occasionFilter === 'inactive' ? '#ef4444' : '#f1f5f9',
                                color: occasionFilter === 'inactive' ? '#ffffff' : '#64748b',
                                transition: 'all 0.2s ease'
                            }"
                        >
                            Inactive View ({{ occasionMeta.inactive_count }})
                        </button>
                    </div>

                    <!-- Occasions Database Table -->
                    <div style="background: #ffffff; border: 1px solid var(--color-border); border-radius: 10px; overflow-x: auto; width: 100%; max-width: 100%; margin-bottom: var(--spacing-md); scrollbar-width: thin;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; min-width: 720px;">
                            <thead>
                                <tr style="background: #FAF8F5; border-bottom: 1px solid var(--color-border); text-align: left;">
                                    <th style="padding: 12px 14px; width: 45px;">#</th>
                                    <th style="padding: 12px 14px; width: 60px;">Image</th>
                                    <th style="padding: 12px 14px;">Occasion Name</th>
                                    <th style="padding: 12px 14px;">Tagline / Subtitle</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 90px;">Status</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 80px;">Toggle</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 100px;">Order</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr 
                                    v-for="(occ, index) in occasionsList" 
                                    :key="occ.id"
                                    style="border-bottom: 1px solid #f1e9df; transition: background 0.15s ease;"
                                    :style="{ background: occ.is_active ? '#ffffff' : '#fafafa' }"
                                >
                                    <td style="padding: 12px 14px; font-weight: bold; color: var(--color-text-muted);">
                                        {{ index + 1 }}
                                    </td>
                                    <td style="padding: 8px 14px;">
                                        <img 
                                            :src="occ.image_url || '/asset/occasion/wedding-Collection.png'" 
                                            :alt="occ.name"
                                            style="width: 44px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;"
                                        />
                                    </td>
                                    <td style="padding: 12px 14px; font-weight: 600; color: #1e293b;">
                                        {{ occ.name }}
                                    </td>
                                    <td style="padding: 12px 14px; color: var(--color-text-muted); font-size: 0.82rem;">
                                        {{ occ.subtitle || '—' }}
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <span :class="['badge', occ.is_active ? 'badge--success' : 'badge--secondary']" style="font-size: 0.75rem;">
                                            {{ occ.is_active ? '🟢 Active' : '⚪ Inactive' }}
                                        </span>
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <input 
                                            type="checkbox" 
                                            :checked="occ.is_active" 
                                            @change="toggleOccasionActive(occ)"
                                            style="width: 18px; height: 18px; cursor: pointer;" 
                                            title="Toggle Status"
                                        />
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <div style="display: flex; gap: 4px; justify-content: center;">
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                :disabled="index === 0" 
                                                @click="moveOccasion(index, -1)"
                                                title="Move Up"
                                            >
                                                ▲
                                            </button>
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                :disabled="index === occasionsList.length - 1" 
                                                @click="moveOccasion(index, 1)"
                                                title="Move Down"
                                            >
                                                ▼
                                            </button>
                                        </div>
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <div style="display: flex; gap: 6px; justify-content: center;">
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                @click="openEditOccasionModal(occ)"
                                                title="Edit Occasion"
                                            >
                                                ✏️
                                            </button>
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; color: #e11d48; border-color: rgba(225,29,72,0.3); font-size: 0.75rem;" 
                                                @click="deleteOccasion(occ)" 
                                                title="Delete Occasion"
                                            >
                                                🗑️
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="occasionsList.length === 0">
                                    <td colspan="8" style="text-align: center; padding: 2.5rem; color: var(--color-text-muted);">
                                        No occasions found in this view.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 9B: SKU CONFIGURATION & AUDIT -->
                <div v-if="activeTab === 'sku'" style="min-width: 0; max-width: 100%; overflow: hidden;">
                    <div class="card-header-title" style="margin-bottom: var(--spacing-xs)">
                        🏷️ Store-Wide SKU Configuration
                    </div>
                    <p style="color: var(--color-text-muted); font-size: 0.85rem; margin-bottom: var(--spacing-lg); line-height: 1.5;">
                        Configure how product variant SKUs are automatically formatted across Maya Sree Fashion. Default convention: <strong>Brand + Category + Style + Color + Size</strong>.
                    </p>

                    <!-- Live Preview Card -->
                    <div style="background: linear-gradient(135deg, #fffdf9 0%, #f9f3e8 100%); border: 1px solid #e6d5b8; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: var(--spacing-lg); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.06em; color: #7a5c2e; font-weight: 600;">
                                Live SKU Preview (Front-Hook Blouses · Maroon · 34-36)
                            </div>
                            <div style="font-family: monospace; font-size: 1.35rem; font-weight: 700; color: #6E1F3A; margin-top: 4px; letter-spacing: 0.04em;">
                                {{ skuLivePreview }}
                            </div>
                        </div>
                        <div style="font-size: 0.78rem; color: var(--color-text-muted); max-width: 320px;">
                            Available tokens: <code>{BRAND}</code>, <code>{CAT}</code>, <code>{STYLE}</code>, <code>{COLOR}</code>, <code>{SIZE}</code>
                        </div>
                    </div>

                    <div class="form-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--spacing-md); margin-bottom: var(--spacing-lg);">
                        <div class="form-group">
                            <label class="form-label">Brand Prefix</label>
                            <input type="text" v-model="settings.sku.brand_prefix" class="form-input" placeholder="MSF" maxlength="10" />
                        </div>

                        <div class="form-group">
                            <label class="form-label">Separator</label>
                            <select v-model="settings.sku.separator" class="form-input">
                                <option value="-">Hyphen ( - )</option>
                                <option value="_">Underscore ( _ )</option>
                                <option value="">None</option>
                            </select>
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">SKU Pattern</label>
                            <input type="text" v-model="settings.sku.pattern" class="form-input" placeholder="{BRAND}-{CAT}-{STYLE}-{COLOR}-{SIZE}" />
                        </div>

                        <div class="form-group">
                            <label class="form-label">Style Number Padding (Digits)</label>
                            <input type="number" min="2" max="8" v-model.number="settings.sku.style_seq_padding" class="form-input" />
                        </div>

                        <div class="form-group">
                            <label class="form-label">Next Style Sequence #</label>
                            <input type="number" min="1" v-model.number="settings.sku.next_style_seq" class="form-input" />
                        </div>

                        <div class="form-group">
                            <label class="form-label">Category Code Length</label>
                            <input type="number" min="2" max="6" v-model.number="settings.sku.category_code_length" class="form-input" />
                        </div>

                        <div class="form-group">
                            <label class="form-label">Color Code Length</label>
                            <input type="number" min="2" max="6" v-model.number="settings.sku.color_code_length" class="form-input" />
                        </div>

                        <div class="form-group">
                            <label class="form-label">Fallback Color Code</label>
                            <input type="text" v-model="settings.sku.fallback_color" class="form-input" placeholder="GEN" maxlength="10" />
                        </div>

                        <div class="form-group">
                            <label class="form-label">Fallback Size Code</label>
                            <input type="text" v-model="settings.sku.fallback_size" class="form-input" placeholder="FS" maxlength="10" />
                        </div>
                    </div>

                    <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; margin-bottom: var(--spacing-xl);">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.9rem;">
                            <input type="checkbox" v-model="settings.sku.auto_generate_on_create" style="width: 16px; height: 16px; accent-color: #6E1F3A;" />
                            Auto-generate SKUs on new product / variant creation
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.9rem;">
                            <input type="checkbox" v-model="settings.sku.uppercase" style="width: 16px; height: 16px; accent-color: #6E1F3A;" />
                            Force UPPERCASE SKUs
                        </label>
                    </div>

                    <!-- Read-Only Existing SKU Audit Table -->
                    <div style="border-top: 1px solid var(--color-border); padding-top: var(--spacing-lg);">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: var(--spacing-md);">
                            <div>
                                <div class="card-header-title" style="font-size: 1rem; margin-bottom: 2px;">
                                    📋 Existing SKU List (Read-Only Audit)
                                </div>
                                <p style="color: var(--color-text-muted); font-size: 0.82rem; margin: 0;">
                                    Inspect current variant SKUs alongside recommended standardized SKUs without modifying live records.
                                </p>
                            </div>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <button type="button" class="btn btn--secondary" @click="fetchSkuAudit" :disabled="skuAuditLoading" style="min-height: 44px; padding: 0 1rem;">
                                    {{ skuAuditLoading ? 'Loading...' : '🔍 Load / Refresh List' }}
                                </button>
                                <button v-if="skuAuditRows.length > 0" type="button" class="btn btn--primary" @click="downloadSkuAuditCsv" style="min-height: 44px; padding: 0 1rem;">
                                    ⬇ Download CSV
                                </button>
                                <button v-if="skuAuditSummary.legacy > 0" type="button" class="btn btn--primary" @click="applySkuStandardization" :disabled="skuStandardizing" style="min-height: 44px; padding: 0 1rem; background: #6E1F3A;">
                                    {{ skuStandardizing ? 'Updating...' : `⚡ Standardize ${skuAuditSummary.legacy} Legacy SKUs` }}
                                </button>
                            </div>
                        </div>

                        <div v-if="skuAuditRows.length > 0" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: var(--spacing-sm);">
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; font-size: 0.8rem;">
                                <span style="background: #f3f4f6; padding: 4px 10px; border-radius: 999px; font-weight: 600;">Total: {{ skuAuditSummary.total }}</span>
                                <span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 999px; font-weight: 600;">Standardized: {{ skuAuditSummary.standardized }}</span>
                                <span style="background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 999px; font-weight: 600;">Legacy: {{ skuAuditSummary.legacy }}</span>
                            </div>
                            <input
                                type="text"
                                v-model="skuAuditSearch"
                                @keyup.enter="fetchSkuAudit"
                                class="form-input"
                                placeholder="Search product, SKU, color, size..."
                                style="max-width: 260px; height: 38px;"
                            />
                        </div>

                        <div v-if="skuAuditRows.length > 0" style="max-height: 360px; overflow: auto; border: 1px solid var(--color-border); border-radius: 8px;">
                            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 0.82rem;">
                                <thead style="position: sticky; top: 0; background: #faf7f2; z-index: 1;">
                                    <tr>
                                        <th style="text-align: left; padding: 10px;">Product</th>
                                        <th style="text-align: left; padding: 10px;">Variant</th>
                                        <th style="text-align: left; padding: 10px;">Current SKU</th>
                                        <th style="text-align: left; padding: 10px;">Recommended SKU</th>
                                        <th style="text-align: center; padding: 10px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="row in filteredSkuAuditRows" :key="row.variant_id" style="border-top: 1px solid var(--color-border);">
                                        <td style="padding: 8px 10px; max-width: 240px;">
                                            <div style="font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ row.product_name }}</div>
                                            <div style="font-size: 0.74rem; color: var(--color-text-muted);">{{ row.category_name }}</div>
                                        </td>
                                        <td style="padding: 8px 10px; white-space: nowrap;">{{ row.color }} / {{ row.size }}</td>
                                        <td style="padding: 8px 10px; font-family: monospace;">{{ row.current_sku }}</td>
                                        <td style="padding: 8px 10px; font-family: monospace; color: #6E1F3A; font-weight: 600;">{{ row.recommended_sku }}</td>
                                        <td style="padding: 8px 10px; text-align: center;">
                                            <span v-if="row.matches_standard" style="background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 999px; font-size: 0.74rem; font-weight: 600;">Standard</span>
                                            <span v-else style="background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 999px; font-size: 0.74rem; font-weight: 600;">Legacy</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tab 10: Hero Banner Slides (Super Admin Only) -->
                <div
                    v-if="activeTab === 'hero_slides' && isSuperAdmin"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-lg);
                    "
                >
                    <!-- Header Section -->
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            flex-wrap: wrap;
                            gap: var(--spacing-sm);
                            border-bottom: 1px solid var(--color-border);
                            padding-bottom: var(--spacing-sm);
                        "
                    >
                        <div>
                            <div
                                class="card-header-title"
                                style="margin-bottom: 2px;"
                            >
                                👑 🖼️ Storefront Hero Banner & Carousel Slides (Super Admin Only)
                            </div>
                            <span style="font-size: 0.85rem; color: var(--color-text-muted);">
                                Manage images, headlines, sub-headings, and action buttons shown on the storefront homepage hero carousel.
                            </span>
                        </div>

                        <button
                            type="button"
                            class="btn btn--primary"
                            @click="openAddHeroSlideModal"
                            style="display: flex; align-items: center; gap: 6px;"
                        >
                            ➕ Add Hero Slide
                        </button>
                    </div>

                    <!-- Slide Filter Tabs -->
                    <div style="display: flex; gap: 8px; border-bottom: 2px solid var(--color-border); padding-bottom: 8px; margin-bottom: 0.5rem; overflow-x: auto;">
                        <button
                            type="button"
                            @click="heroSlideFilter = 'all'"
                            :style="{
                                padding: '6px 14px',
                                borderRadius: '20px',
                                border: 'none',
                                fontSize: '0.85rem',
                                fontWeight: '600',
                                cursor: 'pointer',
                                backgroundColor: heroSlideFilter === 'all' ? '#6E1F3A' : '#f1f5f9',
                                color: heroSlideFilter === 'all' ? '#ffffff' : '#64748b',
                            }"
                        >
                            All Slides ({{ heroSlidesList.length }})
                        </button>
                        <button
                            type="button"
                            @click="heroSlideFilter = 'active'"
                            :style="{
                                padding: '6px 14px',
                                borderRadius: '20px',
                                border: 'none',
                                fontSize: '0.85rem',
                                fontWeight: '600',
                                cursor: 'pointer',
                                backgroundColor: heroSlideFilter === 'active' ? '#10b981' : '#f1f5f9',
                                color: heroSlideFilter === 'active' ? '#ffffff' : '#64748b',
                            }"
                        >
                            Active Only ({{ heroSlidesList.filter(s => s.is_active).length }})
                        </button>
                    </div>

                    <!-- Slides Table -->
                    <div style="background: #ffffff; border: 1px solid var(--color-border); border-radius: 10px; overflow-x: auto; width: 100%; max-width: 100%; margin-bottom: var(--spacing-md); scrollbar-width: thin;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; min-width: 780px;">
                            <thead>
                                <tr style="background: #FAF8F5; border-bottom: 1px solid var(--color-border); text-align: left;">
                                    <th style="padding: 12px 14px; width: 45px;">#</th>
                                    <th style="padding: 12px 14px; width: 140px;">Banner Images</th>
                                    <th style="padding: 12px 14px;">Slide Details & Headline</th>
                                    <th style="padding: 12px 14px; width: 140px;">CTA Button</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 90px;">Status</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 80px;">Toggle</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 90px;">Order</th>
                                    <th style="padding: 12px 14px; text-align: center; width: 110px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr 
                                    v-for="(slide, index) in filteredHeroSlides" 
                                    :key="slide.id"
                                    style="border-bottom: 1px solid #f1e9df; transition: background 0.15s ease;"
                                    :style="{ background: slide.is_active ? '#ffffff' : '#fafafa' }"
                                >
                                    <td style="padding: 12px 14px; font-weight: bold; color: var(--color-text-muted);">
                                        {{ index + 1 }}
                                    </td>
                                    <td style="padding: 8px 14px;">
                                        <div style="display: flex; gap: 6px; align-items: center;">
                                            <div title="Main Left Image" style="width: 48px; height: 64px; border-radius: 6px; overflow: hidden; border: 1px solid #e2e8f0; background: #FAF8F5; display: flex; align-items: center; justify-content: center;">
                                                <img :src="slide.left_image" alt="Main Banner" style="width: 100%; height: 100%; object-fit: cover;" />
                                            </div>
                                            <div v-if="slide.right_image" title="Showcase Sub Image" style="width: 40px; height: 54px; border-radius: 6px; overflow: hidden; border: 1px solid #e2e8f0; background: #FAF8F5; display: flex; align-items: center; justify-content: center;">
                                                <img :src="slide.right_image" alt="Showcase Sub" style="width: 100%; height: 100%; object-fit: cover;" />
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 12px 14px;">
                                        <div v-if="slide.display_mode === 'image_only'" style="margin-bottom: 4px;">
                                            <span class="badge" style="background: #fef3c7; color: #92400e; font-size: 0.7rem; font-weight: 700;">🖼️ IMAGE ONLY BANNER</span>
                                        </div>
                                        <div v-if="slide.tag" style="font-size: 0.72rem; color: #B68D40; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                            🏷️ {{ slide.tag }}
                                        </div>
                                        <div v-if="slide.script_text" style="font-size: 0.8rem; color: #6E1F3A; font-style: italic; font-weight: 600;">
                                            {{ slide.script_text }}
                                        </div>
                                        <div style="font-weight: 700; color: #1e293b; font-size: 0.95rem; line-height: 1.3; margin: 2px 0;" v-html="slide.title"></div>
                                        <div v-if="slide.description" style="font-size: 0.8rem; color: var(--color-text-muted); line-height: 1.3; max-width: 320px;">
                                            {{ slide.description }}
                                        </div>
                                    </td>
                                    <td style="padding: 12px 14px;">
                                        <span class="badge" style="background: #fdf2f4; color: #6E1F3A; border: 1px solid #fecdd3; font-weight: 600; font-size: 0.75rem;">
                                            {{ slide.button_text || 'SHOP NOW' }}
                                        </span>
                                        <div style="font-size: 0.75rem; color: #64748b; margin-top: 2px;">
                                            {{ slide.button_link || '/shop' }}
                                        </div>
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <span :class="['badge', slide.is_active ? 'badge--success' : 'badge--secondary']" style="font-size: 0.75rem;">
                                            {{ slide.is_active ? '🟢 Active' : '⚪ Inactive' }}
                                        </span>
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <input 
                                            type="checkbox" 
                                            :checked="slide.is_active" 
                                            @change="toggleHeroSlideActive(slide)"
                                            style="width: 18px; height: 18px; cursor: pointer;" 
                                            title="Toggle Status"
                                        />
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <div style="display: flex; gap: 4px; justify-content: center;">
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                :disabled="index === 0" 
                                                @click="moveHeroSlide(index, -1)"
                                                title="Move Up"
                                            >
                                                ▲
                                            </button>
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                :disabled="index === heroSlidesList.length - 1" 
                                                @click="moveHeroSlide(index, 1)"
                                                title="Move Down"
                                            >
                                                ▼
                                            </button>
                                        </div>
                                    </td>
                                    <td style="padding: 12px 14px; text-align: center;">
                                        <div style="display: flex; gap: 6px; justify-content: center;">
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; font-size: 0.75rem;" 
                                                @click="openEditHeroSlideModal(slide)"
                                                title="Edit Hero Slide"
                                            >
                                                ✏️
                                            </button>
                                            <button 
                                                type="button" 
                                                class="btn btn--secondary btn--sm" 
                                                style="padding: 2px 8px; color: #e11d48; border-color: rgba(225,29,72,0.3); font-size: 0.75rem;" 
                                                @click="deleteHeroSlide(slide)" 
                                                title="Delete Hero Slide"
                                            >
                                                🗑️
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="filteredHeroSlides.length === 0">
                                    <td colspan="8" style="text-align: center; padding: 2.5rem; color: var(--color-text-muted);">
                                        No hero slides found in this view. Click "Add Hero Slide" to create one.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 11: Our Story & Founder Image (Super Admin Only) -->
                <div
                    v-if="activeTab === 'story_image' && isSuperAdmin"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-lg);
                    "
                >
                    <!-- Header Section -->
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            flex-wrap: wrap;
                            gap: var(--spacing-sm);
                            border-bottom: 1px solid var(--color-border);
                            padding-bottom: var(--spacing-md);
                        "
                    >
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="background: linear-gradient(135deg, #6E1F3A, #9b2c4d); color: #fff; padding: 2px 8px; border-radius: 6px; font-size: 0.72rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                    👑 SUPER ADMIN
                                </span>
                                <h2 class="card-header-title" style="margin: 0;">
                                    Our Story & Founder Portrait
                                </h2>
                            </div>
                            <span class="text-muted" style="font-size: 0.85rem; display: block; margin-top: 4px;">
                                Manage the featured arched portrait shown in the "Where Comfort Meets Beauty & Elegance" section on the storefront homepage.
                            </span>
                        </div>
                    </div>

                    <!-- Main Grid: Preview & Settings Form -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem; align-items: start;">
                        <!-- Left: Arched Live Preview -->
                        <div style="display: flex; flex-direction: column; align-items: center; background: #faf8f5; border: 1px solid #e8decb; border-radius: 12px; padding: 1.5rem; text-align: center;">
                            <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #8c7355; letter-spacing: 0.05em; margin-bottom: 0.75rem;">
                                Live Storefront Preview
                            </span>
                            
                            <div style="width: 200px; aspect-ratio: 4/5; border-radius: 80px 80px 8px 8px; overflow: hidden; border: 4px solid #ffffff; box-shadow: 0 10px 25px -5px rgba(110, 31, 58, 0.15); background: #faf8f5; display: flex; align-items: center; justify-content: center;">
                                <img 
                                    :src="storyAdminPreview || storyAdminImage || '/asset/mother.jpg'" 
                                    alt="Story Founder Portrait" 
                                    :style="{ width: '100%', height: '100%', objectFit: storyAdminFit, objectPosition: storyAdminPosition, display: 'block' }" 
                                />
                            </div>

                            <div style="margin-top: 1rem; display: flex; flex-direction: column; gap: 4px;">
                                <span v-if="storyAdminImage && storyAdminImage !== '/asset/mother.jpg'" style="display: inline-flex; align-items: center; justify-content: center; gap: 4px; background: #ecfdf5; color: #047857; font-size: 0.75rem; font-weight: 600; padding: 3px 10px; border-radius: 20px; border: 1px solid #a7f3d0;">
                                    ✓ Custom Image Active
                                </span>
                                <span v-else style="display: inline-flex; align-items: center; justify-content: center; gap: 4px; background: #f1f5f9; color: #475569; font-size: 0.75rem; font-weight: 600; padding: 3px 10px; border-radius: 20px; border: 1px solid #cbd5e1;">
                                    Default System Image
                                </span>
                            </div>
                        </div>

                        <!-- Right: Actions & Upload Controls -->
                        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                            <!-- Fit Mode Selector -->
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                <label class="form-label" style="font-weight: 600; color: #334155; margin: 0;">
                                    Image Fit & Framing Mode:
                                </label>
                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                    <button 
                                        type="button" 
                                        class="btn"
                                        :class="storyAdminFit === 'contain' ? 'btn--primary' : 'btn--secondary'"
                                        @click="setStoryFit('contain', 'center')"
                                        style="padding: 7px 14px; font-size: 0.8rem; font-weight: 600;"
                                    >
                                        🔲 Fit Entire Photo (No Crop / Full View)
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn"
                                        :class="storyAdminFit === 'cover' && storyAdminPosition === 'top center' ? 'btn--primary' : 'btn--secondary'"
                                        @click="setStoryFit('cover', 'top center')"
                                        style="padding: 7px 14px; font-size: 0.8rem; font-weight: 600;"
                                    >
                                        👤 Fill Frame (Face / Top Focus)
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn"
                                        :class="storyAdminFit === 'cover' && storyAdminPosition === 'center' ? 'btn--primary' : 'btn--secondary'"
                                        @click="setStoryFit('cover', 'center')"
                                        style="padding: 7px 14px; font-size: 0.8rem; font-weight: 600;"
                                    >
                                        🎯 Fill Frame (Centered)
                                    </button>
                                </div>
                                <span class="text-muted" style="font-size: 0.78rem;">
                                    <span v-if="storyAdminFit === 'contain'"><strong>Fit Entire Photo:</strong> Fits the complete portrait into the arched frame without cutting off head or feet.</span>
                                    <span v-else-if="storyAdminPosition === 'top center'"><strong>Face / Top Focus:</strong> Fills the arched frame aligned to the top, keeping the face in view.</span>
                                    <span v-else><strong>Centered Fill:</strong> Fills the entire arch centered.</span>
                                </span>
                            </div>

                            <!-- Source Mode Selector (Upload vs URL) -->
                            <div style="display: flex; gap: 8px; background: #f1f5f9; padding: 4px; border-radius: 8px; max-width: 320px;">
                                <button 
                                    type="button" 
                                    class="btn"
                                    :class="storyAdminMode === 'file' ? 'btn--primary' : 'btn--secondary'"
                                    @click="storyAdminMode = 'file'"
                                    style="flex: 1; padding: 6px 12px; font-size: 0.82rem; font-weight: 600; justify-content: center;"
                                >
                                    📁 Upload File
                                </button>
                                <button 
                                    type="button" 
                                    class="btn"
                                    :class="storyAdminMode === 'url' ? 'btn--primary' : 'btn--secondary'"
                                    @click="storyAdminMode = 'url'"
                                    style="flex: 1; padding: 6px 12px; font-size: 0.82rem; font-weight: 600; justify-content: center;"
                                >
                                    🔗 Image URL
                                </button>
                            </div>

                            <!-- File Drop / Upload Box -->
                            <div 
                                v-if="storyAdminMode === 'file'"
                                style="border: 2px dashed #cbd5e1; border-radius: 10px; padding: 1.75rem 1.25rem; text-align: center; cursor: pointer; background: #f8fafc; transition: all 0.2s ease;"
                                @click="triggerStoryAdminFileInput"
                                @dragover.prevent
                                @drop.prevent="handleStoryAdminFileDrop"
                            >
                                <input 
                                    ref="storyAdminFileInput" 
                                    type="file" 
                                    accept="image/jpeg,image/png,image/webp,image/avif" 
                                    style="display: none;" 
                                    @change="handleStoryAdminFileSelect"
                                />
                                <div v-if="storyAdminFile" style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                                    <span style="font-size: 0.95rem; font-weight: 600; color: #166534;">
                                        ✓ Selected: {{ storyAdminFile.name }}
                                    </span>
                                    <span style="font-size: 0.78rem; color: #64748b;">
                                        {{ (storyAdminFile.size / 1024 / 1024).toFixed(2) }} MB • Click to choose a different file
                                    </span>
                                </div>
                                <div v-else style="display: flex; flex-direction: column; align-items: center; gap: 8px; color: #64748b;">
                                    <span style="font-size: 2rem;">📤</span>
                                    <span style="font-size: 0.95rem; font-weight: 600; color: #1e293b;">Click to upload or drag and drop</span>
                                    <span style="font-size: 0.78rem;">JPG, PNG, WEBP up to 10MB</span>
                                </div>
                            </div>

                            <!-- URL Input Box -->
                            <div v-else class="form-group" style="margin: 0;">
                                <label class="form-label" style="font-weight: 600; color: #334155;">Direct Image URL</label>
                                <input 
                                    type="url" 
                                    v-model="storyAdminUrlInput" 
                                    class="form-input" 
                                    placeholder="https://yourdomain.com/images/founder.jpg"
                                    @input="onStoryAdminUrlInput"
                                    style="font-size: 0.9rem;"
                                />
                                <span class="text-muted" style="font-size: 0.78rem; display: block; margin-top: 4px;">
                                    Paste a public image URL to use as the founder story portrait.
                                </span>
                            </div>

                            <!-- Feedback Messages -->
                            <div v-if="storyAdminError" style="padding: 10px 14px; border-radius: 8px; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; font-size: 0.85rem;">
                                {{ storyAdminError }}
                            </div>
                            <div v-if="storyAdminMsg" style="padding: 10px 14px; border-radius: 8px; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; font-size: 0.85rem; font-weight: 600;">
                                {{ storyAdminMsg }}
                            </div>

                            <!-- Action Buttons -->
                            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap; margin-top: 0.5rem;">
                                <button 
                                    type="button" 
                                    class="btn btn--primary" 
                                    @click="saveStoryAdminImage"
                                    :disabled="storyAdminSaving"
                                    style="padding: 10px 24px; font-size: 0.9rem;"
                                >
                                    {{ storyAdminSaving ? 'Saving...' : '💾 Save & Update Story Image' }}
                                </button>
                                
                                <button 
                                    type="button" 
                                    class="btn btn--secondary" 
                                    @click="resetStoryAdminToDefault"
                                    :disabled="storyAdminSaving || (storyAdminImage === '/asset/mother.jpg' && !storyAdminFile && !storyAdminUrlInput && storyAdminFit === 'contain')"
                                    style="padding: 10px 16px; font-size: 0.85rem; color: #b91c1c;"
                                    title="Restore original founder photo"
                                >
                                    🔄 Reset to Original Default
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 12: Festival Mode Management -->
                <div
                    v-if="activeTab === 'festival_mode'"
                    style="
                        display: flex;
                        flex-direction: column;
                        gap: var(--spacing-lg);
                    "
                >
                    <!-- Header & Live Status Card -->
                    <div style="background: linear-gradient(135deg, #6E1F3A 0%, #4A1224 100%); color: #FAF8F5; padding: 1.5rem; border-radius: 12px; border: 1.5px solid #D4AF37; box-shadow: 0 8px 24px rgba(110, 31, 58, 0.25);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="font-size: 1.5rem;">🎉</span>
                                    <h2 style="font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: #F7E7A9; margin: 0;">Festival Mode & Celebration Styling</h2>
                                </div>
                                <p style="font-size: 0.85rem; color: #F3E8EE; margin: 6px 0 0 0; max-width: 650px;">
                                    Transform your storefront with festive themes. Applies to the 3 targeted sections (Hero Section, Section Header, Product Cards) and the Cinematic Splash Screen.
                                </p>
                            </div>
                            <div>
                                <span v-if="festivalForm.is_enabled" style="display: inline-flex; align-items: center; gap: 6px; background: #065f46; color: #a7f3d0; border: 1px solid #34d399; padding: 6px 14px; border-radius: 9999px; font-weight: 700; font-size: 0.8rem; box-shadow: 0 2px 8px rgba(52, 211, 153, 0.3);">
                                    <span style="width: 8px; height: 8px; background: #34d399; border-radius: 50%; display: inline-block;"></span>
                                    LIVE ON STOREFRONT
                                </span>
                                <span v-else style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); color: #FAF8F5; border: 1px solid rgba(255,255,255,0.3); padding: 6px 14px; border-radius: 9999px; font-weight: 600; font-size: 0.8rem;">
                                    ⚪ INACTIVE (STANDARD MODE)
                                </span>
                            </div>
                        </div>

                        <!-- Master Enable / Disable Switch -->
                        <div style="margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid rgba(212, 175, 55, 0.35); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                                <input 
                                    type="checkbox" 
                                    v-model="festivalForm.is_enabled" 
                                    style="width: 22px; height: 22px; accent-color: #D4AF37; cursor: pointer;"
                                />
                                <span style="font-weight: 700; font-size: 1rem; color: #FFFFFF;">
                                    Enable Festival Mode Storefront
                                </span>
                            </label>
                            <span style="font-size: 0.8rem; color: #F7E7A9;">
                                Toggle off at any time to instantly revert to standard luxury styling.
                            </span>
                        </div>
                    </div>

                    <!-- Block 1: Festival Preset & General Details -->
                    <div class="glass-panel" style="padding: var(--spacing-md); display: flex; flex-direction: column; gap: var(--spacing-md);">
                        <div class="card-header-title" style="color: #6E1F3A; font-weight: 700; display: flex; align-items: center; justify-content: space-between;">
                            <span>✨ Active Festival Campaign & Presets</span>
                            <span style="font-size: 0.75rem; color: #6E1F3A; font-weight: 600; background: #FDF2F8; padding: 2px 8px; border-radius: 6px;">Campaign Core</span>
                        </div>

                        <!-- One-Click Festival Presets -->
                        <div>
                            <span style="font-size: 0.78rem; color: #475569; font-weight: 600; display: block; margin-bottom: 6px;">
                                ⚡ One-Click Festival Presets (Click to auto-populate festival name, icons & matching texts):
                            </span>
                            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                <button 
                                    type="button" 
                                    class="btn btn--secondary btn--sm" 
                                    :style="festivalForm.festival_key === 'diwali' ? 'background: #6E1F3A; color: #FFF; border-color: #D4AF37;' : ''"
                                    style="font-size: 0.78rem; padding: 5px 12px; border-radius: 20px; font-weight: 600;"
                                    @click="applyFestivalCampaignPreset('diwali')"
                                >
                                    🪔 Diwali (Festival of Lights)
                                </button>
                                <button 
                                    type="button" 
                                    class="btn btn--secondary btn--sm" 
                                    :style="festivalForm.festival_key === 'pongal' ? 'background: #6E1F3A; color: #FFF; border-color: #D4AF37;' : ''"
                                    style="font-size: 0.78rem; padding: 5px 12px; border-radius: 20px; font-weight: 600;"
                                    @click="applyFestivalCampaignPreset('pongal')"
                                >
                                    🌾 Pongal / Makar Sankranti
                                </button>
                                <button 
                                    type="button" 
                                    class="btn btn--secondary btn--sm" 
                                    :style="festivalForm.festival_key === 'eid' ? 'background: #6E1F3A; color: #FFF; border-color: #D4AF37;' : ''"
                                    style="font-size: 0.78rem; padding: 5px 12px; border-radius: 20px; font-weight: 600;"
                                    @click="applyFestivalCampaignPreset('eid')"
                                >
                                    🌙 Eid Mubarak
                                </button>
                                <button 
                                    type="button" 
                                    class="btn btn--secondary btn--sm" 
                                    :style="festivalForm.festival_key === 'navratri' ? 'background: #6E1F3A; color: #FFF; border-color: #D4AF37;' : ''"
                                    style="font-size: 0.78rem; padding: 5px 12px; border-radius: 20px; font-weight: 600;"
                                    @click="applyFestivalCampaignPreset('navratri')"
                                >
                                    ✨ Navratri & Dussehra
                                </button>
                                <button 
                                    type="button" 
                                    class="btn btn--secondary btn--sm" 
                                    :style="festivalForm.festival_key === 'newyear' ? 'background: #6E1F3A; color: #FFF; border-color: #D4AF37;' : ''"
                                    style="font-size: 0.78rem; padding: 5px 12px; border-radius: 20px; font-weight: 600;"
                                    @click="applyFestivalCampaignPreset('newyear')"
                                >
                                    🎁 Christmas & New Year
                                </button>
                            </div>
                        </div>

                        <div class="responsive-grid-1-2" style="gap: var(--spacing-md);">
                            <div class="form-group">
                                <label class="form-label">Active Festival Celebration Type</label>
                                <select v-model="festivalForm.festival_key" class="form-input" @change="applyFestivalCampaignPreset(festivalForm.festival_key)">
                                    <option value="diwali">🪔 Diwali (Festival of Lights)</option>
                                    <option value="pongal">🌾 Pongal / Makar Sankranti</option>
                                    <option value="navratri">✨ Navratri & Durga Puja</option>
                                    <option value="eid">🌙 Eid Celebration</option>
                                    <option value="newyear">⭐ Christmas & New Year</option>
                                    <option value="custom">👑 Custom Festive Campaign</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="display: flex; justify-content: space-between; align-items: center;">
                                    <span>Festival Name</span>
                                    <button 
                                        type="button" 
                                        class="btn btn--secondary btn--sm" 
                                        style="font-size: 0.72rem; padding: 2px 8px; border-radius: 6px; color: #6E1F3A; font-weight: 600;"
                                        @click="autoFillFromFestivalName"
                                        title="Auto-fill hero badge, floating pill and revealed tags based on this festival name"
                                    >
                                        ⚡ Auto-sync matching texts
                                    </button>
                                </label>
                                <input 
                                    type="text" 
                                    v-model="festivalForm.festival_name" 
                                    class="form-input" 
                                    placeholder="e.g. Diwali, Pongal, Eid, Navratri, Onam..." 
                                    @input="autoFillFromFestivalName"
                                />
                                <span class="text-muted" style="font-size: 0.75rem;">Type any festival name. All floating badges, tags, and offers adapt dynamically.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Block 1B: Festival Gift Reveal, Floating Badges & Icons Customization -->
                    <div class="glass-panel" style="padding: var(--spacing-md); display: flex; flex-direction: column; gap: var(--spacing-md); border: 1.5px solid #E6C887; background: #FFFCF7;">
                        <div class="card-header-title" style="color: #6E1F3A; font-weight: 700; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 1.25rem;">🎁</span>
                                <span>Festival Icon & Dynamic Storefront Texts</span>
                            </div>
                            <span style="font-size: 0.75rem; color: #065f46; font-weight: 700; background: #DCFCE7; padding: 3px 10px; border-radius: 9999px; border: 1px solid #86EFAC;">
                                Direct Storefront Control
                            </span>
                        </div>
                        <p style="font-size: 0.82rem; color: #555; margin: 0;">
                            Change the festival icon and update all text labels shown on the <strong>Hero Floating Pill</strong>, the <strong>Bottom Floating Shortcut</strong>, and the <strong>Revealed Gift Modal & Voucher Card</strong>.
                        </p>

                        <!-- Icon Selection Grid -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 700; color: #2D2424; margin-bottom: 8px; display: block;">
                                Choose Festival Icon / Motif:
                            </label>
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px;">
                                <div 
                                    v-for="ico in festivalIconList" 
                                    :key="ico.key"
                                    @click="festivalForm.festival_icon = ico.key"
                                    :style="festivalForm.festival_icon === ico.key ? 'border: 2px solid #6E1F3A; background: #FFF5F7; box-shadow: 0 4px 12px rgba(110, 31, 58, 0.15);' : 'border: 1px solid #E5E0D8; background: #FFFFFF;'"
                                    style="padding: 10px 8px; border-radius: 10px; cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; text-align: center; transition: all 0.2s ease;"
                                >
                                    <div style="height: 38px; display: flex; align-items: center; justify-content: center;">
                                        <FestiveIcon :name="ico.key" size="preview" />
                                    </div>
                                    <strong style="font-size: 0.78rem; color: #1e293b; line-height: 1.1;">{{ ico.label }}</strong>
                                    <span style="font-size: 0.68rem; color: #64748b; line-height: 1.1;">{{ ico.desc }}</span>
                                    <span v-if="festivalForm.festival_icon === ico.key" style="font-size: 0.65rem; color: #047857; font-weight: 700; background: #D1FAE5; padding: 1px 6px; border-radius: 4px;">
                                        ✓ Selected
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Custom Emoji Input if "custom" is selected -->
                        <div v-if="festivalForm.festival_icon === 'custom'" class="form-group" style="background: #FFF; padding: 10px; border-radius: 8px; border: 1px dashed #C8A15A;">
                            <label class="form-label">Custom Emoji or Symbol Character</label>
                            <input 
                                type="text" 
                                v-model="festivalForm.custom_icon_char" 
                                class="form-input" 
                                placeholder="Type or paste any emoji (e.g. 🏮, 🪔, 🌸, 🦚, 🥮, 🌟)"
                                maxlength="6"
                                @input="festivalForm.festival_icon = festivalForm.custom_icon_char || 'custom'"
                            />
                        </div>

                        <!-- ⚡ Live Interactive Preview of All 4 Elements -->
                        <div style="background: #FCFAF7; border: 1.5px dashed #D4AF37; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; gap: 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 6px;">
                                <strong style="font-size: 0.8rem; font-weight: 700; color: #6E1F3A; text-transform: uppercase; letter-spacing: 0.06em;">
                                    ⚡ Live Component Previews (Updates Instantly as you Type & Pick Icons)
                                </strong>
                                <span style="font-size: 0.72rem; color: #8A6D3B; font-weight: 600;">Reflects Customer Storefront Exactly</span>
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px;">
                                <!-- 1. Hero Floating Badge Preview -->
                                <div style="background: #FFFFFF; border: 1px solid #E5E0D8; border-radius: 10px; padding: 12px; display: flex; flex-direction: column; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                                    <span style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase;">
                                        1. Hero Banner Floating Pill (Top Left)
                                    </span>
                                    <div style="position: relative; width: 68px; height: 72px; display: flex; align-items: center; justify-content: center; background: radial-gradient(circle, rgba(200, 161, 90, 0.2) 0%, transparent 70%); border-radius: 50%;">
                                        <FestiveIcon :name="festivalForm.festival_icon || 'diya'" size="hero" />
                                        <div style="position: absolute; bottom: -8px; background: #FCFAF7; border: 1px solid #C8A15A; color: #6E1F3A; font-size: 0.62rem; font-weight: 700; padding: 2px 8px; border-radius: 12px; white-space: nowrap; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                                            {{ festivalForm.hero_offer_text || `${festivalForm.festival_name || 'Diwali'} Offer ✨` }}
                                        </div>
                                    </div>
                                    <span style="font-size: 0.68rem; color: #94a3b8; margin-top: 10px;">Rendered on Hero Banner (Image 1 top)</span>
                                </div>

                                <!-- 2. Bottom Floating Shortcut Bar Preview -->
                                <div style="background: #FFFFFF; border: 1px solid #E5E0D8; border-radius: 10px; padding: 12px; display: flex; flex-direction: column; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                                    <span style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase;">
                                        2. Bottom Floating Shortcut Pill
                                    </span>
                                    <div style="display: inline-flex; align-items: center; gap: 8px; background: #FCFAF7; border: 1.5px solid #C8A15A; padding: 6px 14px; border-radius: 9999px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); margin-top: 14px;">
                                        <div style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                                            <FestiveIcon :name="festivalForm.festival_icon || 'diya'" size="mini" />
                                        </div>
                                        <strong style="font-size: 0.75rem; color: #6E1F3A; letter-spacing: 0.5px; font-weight: 700;">
                                            {{ festivalForm.floating_bar_text || `REVEAL YOUR ${(festivalForm.festival_name || 'DIWALI').toUpperCase()} GIFT` }}
                                        </strong>
                                        <span style="font-size: 0.8rem; color: #C8A15A;">✨</span>
                                        <span style="width: 18px; height: 18px; background: rgba(0,0,0,0.7); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; margin-left: 2px;">✕</span>
                                    </div>
                                    <span style="font-size: 0.68rem; color: #94a3b8; margin-top: 10px;">Rendered at bottom left (Image 1 bottom)</span>
                                </div>

                                <!-- 3. Revealed Modal Tagline Preview -->
                                <div style="background: #FFFFFF; border: 1px solid #E5E0D8; border-radius: 10px; padding: 12px; display: flex; flex-direction: column; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                                    <span style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase;">
                                        3. Revealed Modal Top Tag
                                    </span>
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 4px; margin-top: 6px;">
                                        <div style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; background: radial-gradient(circle, rgba(200, 161, 90, 0.25) 0%, transparent 70%); border-radius: 50%;">
                                            <FestiveIcon :name="festivalForm.festival_icon || 'diya'" size="revealed" />
                                        </div>
                                        <span style="font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px; color: #C8A15A; text-transform: uppercase;">
                                            {{ festivalForm.revealed_festive_tag || `✦ ${(festivalForm.festival_name || 'DIWALI').toUpperCase()} FESTIVE GIFT UNLOCKED ✦` }}
                                        </span>
                                        <strong style="font-family: 'Playfair Display', serif; font-size: 1.05rem; color: #6E1F3A;">
                                            Enjoy 10% OFF
                                        </strong>
                                    </div>
                                    <span style="font-size: 0.68rem; color: #94a3b8; margin-top: 6px;">Rendered inside Reveal Modal (Image 2 top)</span>
                                </div>

                                <!-- 4. Voucher Card Badge Preview -->
                                <div style="background: #FFFFFF; border: 1px solid #E5E0D8; border-radius: 10px; padding: 12px; display: flex; flex-direction: column; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                                    <span style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase;">
                                        4. Voucher Ticket Badge
                                    </span>
                                    <div style="background: #FCFAF7; border: 1px solid #E6C887; border-radius: 8px; padding: 8px 14px; width: 100%; display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                                        <span style="font-size: 0.65rem; color: #64748b; font-weight: 600;">USE PROMO CODE</span>
                                        <span style="background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; font-size: 0.68rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; letter-spacing: 0.5px;">
                                            {{ festivalForm.voucher_badge_text || `${(festivalForm.festival_name || 'DIWALI').toUpperCase()} SPECIAL` }}
                                        </span>
                                    </div>
                                    <span style="font-size: 0.68rem; color: #94a3b8; margin-top: 10px;">Rendered on coupon card (Image 2 bottom)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Editable Text Inputs Grid -->
                        <div class="responsive-grid-1-2" style="gap: var(--spacing-md); margin-top: 4px;">
                            
                            <!-- 1. Hero Offer Text -->
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 600;">
                                    Hero Floating Badge Text (Image 1 Top)
                                </label>
                                <input 
                                    type="text" 
                                    v-model="festivalForm.hero_offer_text" 
                                    class="form-input" 
                                    :placeholder="`${festivalForm.festival_name || 'Diwali'} Offer ✨`"
                                />
                                <span class="text-muted" style="font-size: 0.75rem;">Appears on the pill badge below the floating hero icon.</span>
                            </div>

                            <!-- 2. Bottom Floating Bar (Desktop) -->
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 600;">
                                    Floating Bottom Bar Text - Desktop (Image 1 Bottom)
                                </label>
                                <input 
                                    type="text" 
                                    v-model="festivalForm.floating_bar_text" 
                                    class="form-input" 
                                    :placeholder="`REVEAL YOUR ${(festivalForm.festival_name || 'DIWALI').toUpperCase()} GIFT`"
                                />
                                <span class="text-muted" style="font-size: 0.75rem;">Main label on bottom-left floating shortcut pill.</span>
                            </div>

                            <!-- 3. Bottom Floating Bar (Mobile) -->
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 600;">
                                    Floating Bottom Bar Text - Mobile
                                </label>
                                <input 
                                    type="text" 
                                    v-model="festivalForm.floating_bar_mobile_text" 
                                    class="form-input" 
                                    :placeholder="`${festivalForm.festival_name || 'Diwali'} Gift ✨`"
                                />
                                <span class="text-muted" style="font-size: 0.75rem;">Compact label shown on mobile screens.</span>
                            </div>

                            <!-- 4. Revealed Festive Tag -->
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 600;">
                                    Modal Header Tagline (Image 2 Top)
                                </label>
                                <input 
                                    type="text" 
                                    v-model="festivalForm.revealed_festive_tag" 
                                    class="form-input" 
                                    :placeholder="`✦ ${(festivalForm.festival_name || 'DIWALI').toUpperCase()} FESTIVE GIFT UNLOCKED ✦`"
                                />
                                <span class="text-muted" style="font-size: 0.75rem;">The golden headline above "Enjoy 10% OFF" in modal.</span>
                            </div>

                            <!-- 5. Voucher Badge Text -->
                            <div class="form-group">
                                <label class="form-label" style="font-weight: 600;">
                                    Voucher Card Badge (Image 2 Bottom)
                                </label>
                                <input 
                                    type="text" 
                                    v-model="festivalForm.voucher_badge_text" 
                                    class="form-input" 
                                    :placeholder="`${(festivalForm.festival_name || 'DIWALI').toUpperCase()} SPECIAL`"
                                />
                                <span class="text-muted" style="font-size: 0.75rem;">Pill badge positioned above the coupon code.</span>
                            </div>

                            <!-- Quick Action to Re-sync with Welcome Gift Tab -->
                            <div class="form-group" style="display: flex; flex-direction: column; justify-content: flex-end;">
                                <button 
                                    type="button" 
                                    class="btn btn--secondary" 
                                    style="padding: 10px; font-size: 0.8rem; font-weight: 600; color: #6E1F3A; border-color: #C8A15A;"
                                    @click="autoFillFromFestivalName"
                                >
                                    🔄 Reset All Texts to Match "{{ festivalForm.festival_name || 'Diwali' }}"
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Block 2: Section 1 - Hero Background Banners & Ornaments -->
                    <div class="glass-panel" style="padding: var(--spacing-md); display: flex; flex-direction: column; gap: var(--spacing-md);">
                        <div class="card-header-title" style="color: #6E1F3A; font-weight: 700; display: flex; align-items: center; justify-content: space-between;">
                            <span>🖼️ Section 1: Hero Background Banners & Ornaments</span>
                            <span style="font-size: 0.75rem; color: #6E1F3A; font-weight: 600; background: #FDF2F8; padding: 2px 8px; border-radius: 6px;">Shared Image 1</span>
                        </div>

                        <!-- Section 1 Enable / Disable Toggle -->
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" v-model="festivalForm.hero_section_enabled" style="width: 18px; height: 18px; accent-color: #6E1F3A; cursor: pointer;" />
                                <span style="font-weight: 700; color: #6E1F3A; font-size: 0.9rem;">Enable Festive Styling on Hero Section</span>
                            </label>
                            <span style="font-size: 0.75rem; color: #64748b;">Controls custom hero banners, overlay tint, badge & ornaments</span>
                        </div>

                        <div v-if="festivalForm.hero_section_enabled" style="display: flex; flex-direction: column; gap: var(--spacing-md);">

                        <!-- Desktop & Mobile Uploaders Grid -->
                        <div class="responsive-grid-1-2" style="gap: var(--spacing-md);">
                            
                            <!-- Desktop Banner -->
                            <div style="background: #FDFBF7; border: 1px solid #E5E0D8; border-radius: 10px; padding: 1rem; display: flex; flex-direction: column; gap: 10px;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <strong style="font-size: 0.85rem; color: #2D2424;">🖥️ Desktop Banner (1920×800)</strong>
                                    <span v-if="festivalForm.hero_desktop_image" style="font-size: 0.72rem; color: #065f46; font-weight: 700;">✓ Banner Set</span>
                                </div>
                                <div style="height: 120px; background: #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; position: relative;">
                                    <img v-if="festivalForm.hero_desktop_image" :src="festivalForm.hero_desktop_image" alt="Desktop Banner Preview" style="width: 100%; height: 100%; object-fit: cover;" />
                                    <span v-else style="font-size: 0.8rem; color: #64748b; text-align: center; padding: 10px;">No custom desktop banner.<br>Uses default luxury background.</span>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <input type="file" ref="desktopFileInputRef" accept="image/*" @change="handleDesktopFileSelect" style="display: none;" />
                                    <button type="button" class="btn btn--secondary" @click="$refs.desktopFileInputRef.click()" :disabled="festivalAdminSaving" style="flex: 1; padding: 6px 12px; font-size: 0.8rem;">
                                        📁 Choose Desktop File
                                    </button>
                                    <button v-if="desktopBannerFile" type="button" class="btn btn--primary" @click="uploadFestivalBanner('desktop')" :disabled="festivalAdminSaving" style="padding: 6px 12px; font-size: 0.8rem;">
                                        Upload
                                    </button>
                                    <button v-if="festivalForm.hero_desktop_image" type="button" class="btn btn--secondary" @click="resetBanner('desktop')" style="color: #b91c1c; padding: 6px 10px; font-size: 0.8rem;" title="Clear banner">
                                        ✕
                                    </button>
                                </div>
                            </div>

                            <!-- Mobile Banner -->
                            <div style="background: #FDFBF7; border: 1px solid #E5E0D8; border-radius: 10px; padding: 1rem; display: flex; flex-direction: column; gap: 10px;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <strong style="font-size: 0.85rem; color: #2D2424;">📱 Mobile Banner (750×900)</strong>
                                    <span v-if="festivalForm.hero_mobile_image" style="font-size: 0.72rem; color: #065f46; font-weight: 700;">✓ Mobile Banner Set</span>
                                </div>
                                <div style="height: 120px; background: #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; position: relative;">
                                    <img v-if="festivalForm.hero_mobile_image" :src="festivalForm.hero_mobile_image" alt="Mobile Banner Preview" style="width: 100%; height: 100%; object-fit: contain;" />
                                    <span v-else style="font-size: 0.8rem; color: #64748b; text-align: center; padding: 10px;">No custom mobile banner.<br>Falls back to desktop banner.</span>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <input type="file" ref="mobileFileInputRef" accept="image/*" @change="handleMobileFileSelect" style="display: none;" />
                                    <button type="button" class="btn btn--secondary" @click="$refs.mobileFileInputRef.click()" :disabled="festivalAdminSaving" style="flex: 1; padding: 6px 12px; font-size: 0.8rem;">
                                        📁 Choose Mobile File
                                    </button>
                                    <button v-if="mobileBannerFile" type="button" class="btn btn--primary" @click="uploadFestivalBanner('mobile')" :disabled="festivalAdminSaving" style="padding: 6px 12px; font-size: 0.8rem;">
                                        Upload
                                    </button>
                                    <button v-if="festivalForm.hero_mobile_image" type="button" class="btn btn--secondary" @click="resetBanner('mobile')" style="color: #b91c1c; padding: 6px 10px; font-size: 0.8rem;" title="Clear banner">
                                        ✕
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Overlay Contrast Tint & Hero Badge -->
                        <div class="responsive-grid-1-2" style="gap: var(--spacing-md); margin-top: 8px;">
                            <div class="form-group">
                                <label class="form-label" style="display: flex; justify-content: space-between;">
                                    <span>Background Overlay Contrast Tint</span>
                                    <strong>{{ Math.round((festivalForm.hero_overlay_opacity || 0) * 100) }}%</strong>
                                </label>
                                <input type="range" v-model.number="festivalForm.hero_overlay_opacity" min="0" max="0.8" step="0.05" class="form-input" style="padding: 4px 0;" />
                                <span class="text-muted" style="font-size: 0.75rem;">Darkens the banner slightly so text and buttons remain crystal clear.</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hero Badge Tagline</label>
                                <input type="text" v-model="festivalForm.header_badge_text" class="form-input" placeholder="e.g. FESTIVAL & WEDDING SPECIAL" />
                                <span class="text-muted" style="font-size: 0.75rem;">Appears as the pill badge directly above the hero title.</span>
                            </div>
                        </div>

                        <!-- Ornaments Toggle & Style -->
                        <div style="background: #FFFDF9; border: 1px solid #F1E5C6; border-radius: 10px; padding: 1rem; display: flex; flex-direction: column; gap: 12px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                    <input type="checkbox" v-model="festivalForm.ornaments_enabled" style="width: 18px; height: 18px; accent-color: #6E1F3A; cursor: pointer;" />
                                    <span style="font-weight: 700; color: #6E1F3A; font-size: 0.9rem;">Show Festive Ornaments on Hero Section</span>
                                </label>
                                <span style="font-size: 0.75rem; color: #8A6D3B;">Hanging Toran along top + floating brass diyas in corner flanks</span>
                            </div>

                            <div v-if="festivalForm.ornaments_enabled" class="responsive-grid-1-2" style="gap: var(--spacing-md); pt-2;">
                                <div class="form-group">
                                    <label class="form-label">Ornament Style Preset</label>
                                    <select v-model="festivalForm.ornament_type" class="form-input">
                                        <option value="diyas_toran">🪔 Brass Diyas & Hanging Marigold Toran (Diwali/Traditional)</option>
                                        <option value="lanterns">🌙 Royal Crescent & Hanging Lanterns (Eid/Regal)</option>
                                        <option value="stars">✨ Twinkling Golden Stars & Ribbon (New Year/Celebration)</option>
                                    </select>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px; font-size: 0.78rem; color: #475569; background: #F8F5F0; padding: 10px; border-radius: 8px;">
                                    <span>🛡️</span>
                                    <span>Engineered with <code>pointer-events: none</code> and GPU CSS transforms so clicks and gestures are never blocked.</span>
                                </div>
                            </div>
                        </div>
                        </div>

                        <div v-else style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 14px; font-size: 0.8rem; color: #64748b;">
                            ⚪ Hero section will display standard banners, badge tagline, and no ornaments even when Festival Mode is active.
                        </div>
                    </div>

                    <!-- Block 3: Section 2 - Section Header ("New Arrivals") -->
                    <div class="glass-panel" style="padding: var(--spacing-md); display: flex; flex-direction: column; gap: var(--spacing-md);">
                        <div class="card-header-title" style="color: #6E1F3A; font-weight: 700; display: flex; align-items: center; justify-content: space-between;">
                            <span>✨ Section 2: Section Headers & Dividers</span>
                            <span style="font-size: 0.75rem; color: #6E1F3A; font-weight: 600; background: #FDF2F8; padding: 2px 8px; border-radius: 6px;">Shared Image 2</span>
                        </div>

                        <!-- Section 2 Enable / Disable Toggle -->
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" v-model="festivalForm.section_headers_enabled" style="width: 18px; height: 18px; accent-color: #6E1F3A; cursor: pointer;" />
                                <span style="font-weight: 700; color: #6E1F3A; font-size: 0.9rem;">Enable Festive Styling on Section Headers & Dividers</span>
                            </label>
                            <span style="font-size: 0.75rem; color: #64748b;">Controls festive section taglines and divider motifs</span>
                        </div>

                        <div v-if="festivalForm.section_headers_enabled" class="responsive-grid-1-2" style="gap: var(--spacing-md);">
                            <div class="form-group">
                                <label class="form-label">Section Tagline Text</label>
                                <input type="text" v-model="festivalForm.section_header_tag" class="form-input" placeholder="e.g. FRESH OFF THE RUNWAY • FESTIVE EDIT" />
                                <span class="text-muted" style="font-size: 0.75rem;">Replaces the uppercase subtitle above "New Arrivals".</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Center Divider Motif</label>
                                <select v-model="festivalForm.section_header_motif" class="form-input">
                                    <option value="diya">🪔 Golden Diya Motif</option>
                                    <option value="sparkle">✨ Golden Sparkle Motif</option>
                                    <option value="diamond">♦ Classic Diamond (Normal)</option>
                                </select>
                                <span class="text-muted" style="font-size: 0.75rem;">Emblem centered on the gold-gradient divider lines.</span>
                            </div>
                        </div>

                        <div v-else style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 14px; font-size: 0.8rem; color: #64748b;">
                            ⚪ Section headers and dividers will display the default standard titles and diamond motif even when Festival Mode is active.
                        </div>
                    </div>

                    <!-- Block 4: Section 3 - Product Cards Discount Badges -->
                    <div class="glass-panel" style="padding: var(--spacing-md); display: flex; flex-direction: column; gap: var(--spacing-md);">
                        <div class="card-header-title" style="color: #6E1F3A; font-weight: 700; display: flex; align-items: center; justify-content: space-between;">
                            <span>🏷️ Section 3: Product Cards Discount Badges</span>
                            <span style="font-size: 0.75rem; color: #6E1F3A; font-weight: 600; background: #FDF2F8; padding: 2px 8px; border-radius: 6px;">Shared Image 3</span>
                        </div>

                        <!-- Toggle -->
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" v-model="festivalForm.product_badges_enabled" style="width: 18px; height: 18px; accent-color: #6E1F3A; cursor: pointer;" />
                                <span style="font-weight: 700; color: #6E1F3A; font-size: 0.9rem;">Apply Festive Styling to Product Card Badges</span>
                            </label>
                            <span style="font-size: 0.75rem; color: #64748b;">Transforms badges on Homepage & Catalog grids</span>
                        </div>

                        <!-- Settings Grid & Live Preview (Visible when enabled) -->
                        <div v-if="festivalForm.product_badges_enabled" style="display: flex; flex-direction: column; gap: var(--spacing-md); margin-top: 4px;">
                            <div class="responsive-grid-1-3" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--spacing-md);">
                                
                                <!-- Icon Selector -->
                                <div class="form-group">
                                    <label class="form-label">Festive Badge Icon</label>
                                    <select v-model="festivalForm.product_badge_icon" class="form-input">
                                        <option value="✨">✨ Sparkle (Classic Festive)</option>
                                        <option value="🪔">🪔 Diya / Deepam (Diwali Tradition)</option>
                                        <option value="🔥">🔥 Flame / Hot Festive Pick</option>
                                        <option value="🎉">🎉 Festive Celebration</option>
                                        <option value="👑">👑 Royal Heritage Crown</option>
                                        <option value="none">∅ None (Text Only)</option>
                                    </select>
                                    <span class="text-muted" style="font-size: 0.75rem;">Icon prepended before badge label.</span>
                                </div>

                                <!-- Theme / Color Preset Selector -->
                                <div class="form-group">
                                    <label class="form-label">Color Theme Preset</label>
                                    <select v-model="festivalForm.product_badge_style" class="form-input">
                                        <option value="maroon_gold">👑 Royal Maroon & Gold</option>
                                        <option value="gold_maroon">🌟 Radiant Gold & Maroon</option>
                                        <option value="emerald_gold">🌿 Festive Emerald & Gold</option>
                                        <option value="crimson_gold">🌹 Royal Crimson & Rose Gold</option>
                                    </select>
                                    <span class="text-muted" style="font-size: 0.75rem;">Foil gradient & border treatment.</span>
                                </div>

                                <!-- Custom Badge Prefix -->
                                <div class="form-group">
                                    <label class="form-label">Custom Badge Prefix (Optional)</label>
                                    <input 
                                        type="text" 
                                        v-model="festivalForm.product_badge_prefix" 
                                        class="form-input" 
                                        placeholder="e.g. DIWALI or FESTIVE" 
                                        maxlength="20"
                                    />
                                    <span class="text-muted" style="font-size: 0.75rem;">Leave empty for standard discount % only.</span>
                                </div>
                            </div>

                            <!-- Live Interactive Badge Preview -->
                            <div style="background: #FDFBF7; border: 1.5px dashed #D4AF37; border-radius: 10px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                    <span style="font-size: 0.78rem; font-weight: 700; color: #6E1F3A; text-transform: uppercase; letter-spacing: 0.05em;">
                                        ⚡ Live Badge Preview (Storefront Product Card)
                                    </span>
                                    <span style="font-size: 0.75rem; color: #64748b;">
                                        Updates instantly based on your selected icon, style preset, and prefix text.
                                    </span>
                                </div>

                                <div style="display: flex; align-items: center; gap: 12px; background: #ffffff; padding: 10px 16px; border-radius: 8px; border: 1px solid #E5E0D8; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                                    <!-- Rendered Badge -->
                                    <div 
                                        :style="getFestivalBadgePreviewStyle" 
                                        style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 6px; font-weight: 700; font-size: 0.82rem; letter-spacing: 0.04em; transition: all 0.25s ease;"
                                    >
                                        <span v-if="festivalForm.product_badge_icon && festivalForm.product_badge_icon !== 'none'">{{ festivalForm.product_badge_icon }}</span>
                                        <span v-if="festivalForm.product_badge_prefix">{{ festivalForm.product_badge_prefix.trim() }}</span>
                                        <span>15% OFF</span>
                                    </div>
                                    <div style="border-left: 1px solid #e2e8f0; padding-left: 12px; display: flex; flex-direction: column;">
                                        <span style="font-weight: 700; font-size: 0.85rem; color: #1e293b;">₹1,699</span>
                                        <span style="font-size: 0.72rem; color: #94a3b8; text-decoration: line-through;">₹1,999</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fallback message if disabled -->
                        <div v-else style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 14px; font-size: 0.8rem; color: #64748b;">
                            ⚪ Product card badges will display the default standard green / black style even when Festival Mode is active.
                        </div>
                    </div>

                    <!-- Block 5: Touchpoint A - Cinematic Splash Screen -->
                    <div class="glass-panel" style="padding: var(--spacing-md); display: flex; flex-direction: column; gap: var(--spacing-md);">
                        <div class="card-header-title" style="color: #6E1F3A; font-weight: 700; display: flex; align-items: center; justify-content: space-between;">
                            <span>🌟 Touchpoint A: Cinematic Splash Screen Greeting</span>
                            <span style="font-size: 0.75rem; color: #6E1F3A; font-weight: 600; background: #FDF2F8; padding: 2px 8px; border-radius: 6px;">App Launch Intro</span>
                        </div>

                        <!-- Main Toggle -->
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" v-model="festivalForm.splash_enabled" style="width: 18px; height: 18px; accent-color: #6E1F3A; cursor: pointer;" />
                                <span style="font-weight: 700; color: #6E1F3A; font-size: 0.9rem;">Show Festive Greeting on Splash Screen</span>
                            </label>
                            <span style="font-size: 0.75rem; color: #64748b;">Displays with glowing golden halo during initial entry</span>
                        </div>

                        <!-- Editable Content (When Enabled) -->
                        <div v-if="festivalForm.splash_enabled" style="display: flex; flex-direction: column; gap: var(--spacing-md); margin-top: 4px;">
                            
                            <!-- Input -->
                            <div class="form-group" style="margin: 0;">
                                <label class="form-label" style="display: flex; justify-content: space-between;">
                                    <span>Splash Screen Greeting Text</span>
                                    <span style="font-size: 0.75rem; color: #94a3b8;">{{ (festivalForm.splash_greeting || '').length }}/120 chars</span>
                                </label>
                                <input 
                                    type="text" 
                                    v-model="festivalForm.splash_greeting" 
                                    class="form-input" 
                                    placeholder="e.g. Wishing You a Joyous Festive Season" 
                                    maxlength="120"
                                />
                            </div>

                            <!-- Quick Preset Greeting Chips -->
                            <div>
                                <span style="font-size: 0.75rem; color: #475569; font-weight: 600; display: block; margin-bottom: 6px;">
                                    ⚡ Quick Suggestion Presets (Click to apply):
                                </span>
                                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    <button 
                                        type="button" 
                                        class="btn btn--secondary btn--sm" 
                                        style="font-size: 0.75rem; padding: 4px 10px; border-radius: 20px;"
                                        @click="festivalForm.splash_greeting = 'Wishing You a Joyous Festive Season'"
                                    >
                                        ✨ Joyous Festive Season
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn btn--secondary btn--sm" 
                                        style="font-size: 0.75rem; padding: 4px 10px; border-radius: 20px;"
                                        @click="festivalForm.splash_greeting = 'Happy Diwali & Prosperous New Year'"
                                    >
                                        🪔 Diwali & New Year
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn btn--secondary btn--sm" 
                                        style="font-size: 0.75rem; padding: 4px 10px; border-radius: 20px;"
                                        @click="festivalForm.splash_greeting = 'Happy Pongal & Makar Sankranti'"
                                    >
                                        🌾 Pongal / Sankranti
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn btn--secondary btn--sm" 
                                        style="font-size: 0.75rem; padding: 4px 10px; border-radius: 20px;"
                                        @click="festivalForm.splash_greeting = 'Eid Mubarak & Blessed Celebrations'"
                                    >
                                        🌙 Eid Mubarak
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn btn--secondary btn--sm" 
                                        style="font-size: 0.75rem; padding: 4px 10px; border-radius: 20px;"
                                        @click="festivalForm.splash_greeting = 'Celebrate in Royal Festive Elegance'"
                                    >
                                        👑 Royal Elegance
                                    </button>
                                </div>
                            </div>

                            <!-- Splash Theme Style Selector -->
                            <div class="form-group" style="margin: 0;">
                                <label class="form-label">Splash Greeting Theme Style</label>
                                <select v-model="festivalForm.splash_style" class="form-input">
                                    <option value="maroon_gold">👑 Royal Maroon & Gold Foil (Primary Brand Contrast - Recommended)</option>
                                    <option value="gold_amber">🌟 Radiant Gold & Amber Glass (Warm Ivory Bloom)</option>
                                    <option value="emerald_gold">🌿 Festive Emerald & Gold (Regal Auspicious Silk)</option>
                                </select>
                                <span class="text-muted" style="font-size: 0.75rem;">Select the visual color preset for the splash screen greeting pill.</span>
                            </div>

                            <!-- Live Splash Greeting Preview Card -->
                            <div style="background: #FCFAF7; border: 1.5px dashed #D4AF37; border-radius: 12px; padding: 18px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; position: relative; overflow: hidden; box-shadow: inset 0 2px 8px rgba(212, 175, 55, 0.06);">
                                <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; flex-wrap: wrap; gap: 8px;">
                                    <span style="font-size: 0.72rem; font-weight: 700; color: #6E1F3A; text-transform: uppercase; letter-spacing: 0.08em;">
                                        ⚡ Live Splash Screen Greeting Preview
                                    </span>
                                    <button 
                                        type="button" 
                                        class="btn btn--primary btn--sm" 
                                        @click="runAdminSplashTest"
                                        style="font-size: 0.76rem; padding: 4px 12px; border-radius: 9999px; background: #6E1F3A; border-color: #D4AF37; display: inline-flex; align-items: center; gap: 6px;"
                                    >
                                        <span>▶️ Test Full Splash Screen</span>
                                    </button>
                                </div>

                                <!-- Mock Brand Title -->
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 4px; margin-top: 4px;">
                                    <div style="font-family: 'Playfair Display', serif; font-size: 1.15rem; font-weight: 600; color: #2D2424; letter-spacing: 0.18em; text-transform: uppercase;">
                                        MAYA SREE FASHION
                                    </div>
                                    <div style="width: 45px; height: 1px; background: linear-gradient(90deg, transparent, #C58F81, transparent);"></div>
                                </div>

                                <!-- Rendered Festive Greeting Pill (Dynamic Style) -->
                                <div 
                                    :style="getSplashGreetingPreviewStyle"
                                    style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 7px 22px; border-radius: 9999px; backdrop-filter: blur(8px); transition: all 0.25s ease;"
                                >
                                    <span style="font-size: 0.85rem; color: #D4AF37;">✨</span>
                                    <span style="font-family: 'Poppins', sans-serif; font-size: 0.82rem; font-weight: 600; letter-spacing: 0.05em; text-transform: capitalize;">
                                        {{ festivalForm.splash_greeting || 'Wishing You a Joyous Festive Season' }}
                                    </span>
                                    <span style="font-size: 0.85rem; color: #D4AF37;">✨</span>
                                </div>
                                
                                <span style="font-size: 0.72rem; color: #94a3b8; font-style: italic;">
                                    Click "▶️ Test Full Splash Screen" above to watch the cinematic entrance animation right now!
                                </span>
                            </div>
                        </div>

                        <!-- Fallback when disabled -->
                        <div v-else style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 14px; font-size: 0.8rem; color: #64748b;">
                            ⚪ Splash screen will display standard luxury branding without festive greeting text.
                        </div>
                    </div>

                    <!-- Save Actions Card -->
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 1rem 0; border-top: 1px solid var(--color-border);">
                        <div>
                            <span v-if="festivalAdminMsg" style="color: #065f46; font-weight: 700; font-size: 0.9rem;">{{ festivalAdminMsg }}</span>
                            <span v-if="festivalAdminError" style="color: #b91c1c; font-weight: 600; font-size: 0.85rem;">{{ festivalAdminError }}</span>
                        </div>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <a href="/" target="_blank" class="btn btn--secondary" style="font-size: 0.85rem; padding: 10px 18px;">
                                👁️ View Storefront Live
                            </a>
                            <button 
                                type="button" 
                                class="btn btn--primary" 
                                @click="saveFestivalSettings"
                                :disabled="festivalAdminSaving"
                                style="padding: 10px 24px; font-size: 0.9rem; font-weight: 700; background: #6E1F3A; border-color: #D4AF37;"
                            >
                                <span v-if="festivalAdminSaving">Saving...</span>
                                <span v-else>💾 Save Festival Settings</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div
                    v-if="!['hero_slides', 'occasions', 'story_image', 'festival_mode'].includes(activeTab)"
                    style="
                        margin-top: var(--spacing-lg);
                        padding-top: var(--spacing-md);
                        border-top: 1px solid var(--color-border);
                        display: flex;
                        justify-content: flex-end;
                        gap: var(--spacing-md);
                        align-items: center;
                    "
                >
                    <span
                        v-if="successMsg"
                        style="
                            color: var(--color-success);
                            font-size: 0.9rem;
                            font-weight: bold;
                        "
                    >
                        {{ successMsg }}
                    </span>
                    <button
                        type="submit"
                        class="btn btn--primary"
                        :disabled="saving"
                    >
                        {{
                            saving
                                ? "Saving configurations..."
                                : "💾 Save Settings"
                        }}
                    </button>
                </div>
            </form>

            <!-- Hero Slide Modal (Super Admin Only) -->
            <div
                v-if="heroSlideModal.isOpen"
                style="
                    position: fixed;
                    inset: 0;
                    background: rgba(15, 23, 42, 0.6);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 9999;
                    padding: 16px;
                "
                @click.self="heroSlideModal.isOpen = false"
            >
                <div
                    style="
                        background: #ffffff;
                        border-radius: 14px;
                        width: 100%;
                        max-width: 620px;
                        max-height: calc(100vh - 40px);
                        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                        display: flex;
                        flex-direction: column;
                        overflow: hidden;
                    "
                >
                    <!-- Header -->
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; flex-shrink: 0; background: #ffffff;">
                        <h3 style="margin: 0; font-family: 'Playfair Display', serif; color: #6E1F3A; font-size: 1.25rem;">
                            {{ heroSlideModal.isEditing ? '✏️ Edit Hero Slide' : '➕ Add New Hero Slide' }}
                        </h3>
                        <button
                            type="button"
                            @click="heroSlideModal.isOpen = false"
                            style="border: none; background: transparent; font-size: 1.2rem; cursor: pointer; color: #64748b; padding: 4px;"
                        >
                            ✕
                        </button>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="submitHeroSlideModal" style="display: flex; flex-direction: column; flex: 1 1 auto; overflow: hidden; margin: 0;">
                        <div style="padding: 18px 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; flex: 1; scrollbar-width: thin;">
                            
                            <!-- Display Mode -->
                            <div class="form-group" style="margin: 0">
                                <label class="form-label" style="font-weight: bold; margin-bottom: 6px; display: block;">Display Mode</label>
                                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.85rem; padding: 6px 12px; border: 1px solid #d1c7bd; border-radius: 8px; background: #faf8f5;">
                                        <input type="radio" value="standard" v-model="heroSlideModal.form.display_mode" />
                                        <span>Standard (Image + Headline &amp; CTA)</span>
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.85rem; padding: 6px 12px; border: 1px solid #d1c7bd; border-radius: 8px; background: #faf8f5;">
                                        <input type="radio" value="image_only" v-model="heroSlideModal.form.display_mode" />
                                        <span>Image-Only Banner (Full-Width Clickable Image)</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Main Image (Left / Desktop) -->
                            <div class="form-group" style="margin: 0">
                                <label class="form-label" style="font-weight: bold; margin-bottom: 4px; display: block;">
                                    {{ heroSlideModal.form.display_mode === 'image_only' ? 'Desktop Banner Image *' : 'Main Left Card Image *' }}
                                    <span style="font-weight: normal; font-size: 0.75rem; color: #64748b; display: block; margin-top: 2px;">
                                        {{ heroSlideModal.form.display_mode === 'image_only'
                                            ? 'Desktop View Recommended Size: 1920 × 650 px (16:5 Wide Landscape, Max 5MB)'
                                            : 'Recommended Size: 800 × 1000 px (4:5 Portrait, Max 5MB)' }}
                                    </span>
                                </label>
                                <div style="display: flex; gap: 14px; align-items: center; background: #faf8f5; border: 1px dashed #d1c7bd; border-radius: 10px; padding: 12px;">
                                    <div style="width: 70px; height: 95px; flex-shrink: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                        <img 
                                            v-if="heroSlideModal.form.left_image" 
                                            :src="heroSlideModal.form.left_image" 
                                            alt="Main Preview" 
                                            style="width: 100%; height: 100%; object-fit: cover;"
                                        />
                                        <span v-else style="font-size: 1.5rem; color: #cbd5e1;">🖼️</span>
                                    </div>
                                    <div style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
                                        <label class="btn btn--secondary btn--sm" style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; width: fit-content;">
                                            <span>{{ heroSlideModal.uploadingLeft ? 'Uploading...' : '📁 Choose Image File' }}</span>
                                            <input 
                                                type="file" 
                                                accept="image/*" 
                                                @change="(e) => handleHeroImageUpload(e, 'left')" 
                                                style="display: none;" 
                                                :disabled="heroSlideModal.uploadingLeft"
                                            />
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="heroSlideModal.form.left_image" 
                                            class="form-input" 
                                            placeholder="Or enter image URL (e.g. /asset/Bottle-Green...)" 
                                            style="font-size: 0.82rem; padding: 6px 10px;"
                                            required
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile Banner Image (Image-Only Responsive Mode) -->
                            <div v-if="heroSlideModal.form.display_mode === 'image_only'" class="form-group" style="margin: 0">
                                <label class="form-label" style="font-weight: bold; margin-bottom: 4px; display: block;">
                                    Mobile Banner Image (Optional — Responsive Mobile View)
                                    <span style="font-weight: normal; font-size: 0.75rem; color: #64748b; display: block; margin-top: 2px;">
                                        Mobile View Recommended Size: 1080 × 1080 px or 1080 × 1350 px (Square / 4:5 Portrait). Falls back to Desktop image if blank.
                                    </span>
                                </label>
                                <div style="display: flex; gap: 14px; align-items: center; background: #faf8f5; border: 1px dashed #d1c7bd; border-radius: 10px; padding: 12px;">
                                    <div style="width: 70px; height: 70px; flex-shrink: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                        <img
                                            v-if="heroSlideModal.form.mobile_image"
                                            :src="heroSlideModal.form.mobile_image"
                                            alt="Mobile Preview"
                                            style="width: 100%; height: 100%; object-fit: cover;"
                                        />
                                        <span v-else style="font-size: 1.4rem; color: #cbd5e1;">📱</span>
                                    </div>
                                    <div style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
                                        <label class="btn btn--secondary btn--sm" style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; width: fit-content;">
                                            <span>{{ heroSlideModal.uploadingMobile ? 'Uploading...' : '📁 Choose Mobile Image' }}</span>
                                            <input
                                                type="file"
                                                accept="image/*"
                                                @change="(e) => handleHeroImageUpload(e, 'mobile')"
                                                style="display: none;"
                                                :disabled="heroSlideModal.uploadingMobile"
                                            />
                                        </label>
                                        <input
                                            type="text"
                                            v-model="heroSlideModal.form.mobile_image"
                                            class="form-input"
                                            placeholder="Or enter mobile banner URL (1080×1080 px)"
                                            style="font-size: 0.82rem; padding: 6px 10px;"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Showcase Image (Right Sub Card) -->
                            <div v-if="heroSlideModal.form.display_mode !== 'image_only'" class="form-group" style="margin: 0">
                                <label class="form-label" style="font-weight: bold; margin-bottom: 4px; display: block;">
                                    Showcase Sub-Card Image (Optional Close-Up)
                                    <span style="font-weight: normal; font-size: 0.75rem; color: #64748b; display: block; margin-top: 2px;">
                                        Recommended Size: 600 × 750 px (4:5 Portrait)
                                    </span>
                                </label>
                                <div style="display: flex; gap: 14px; align-items: center; background: #faf8f5; border: 1px dashed #d1c7bd; border-radius: 10px; padding: 12px;">
                                    <div style="width: 60px; height: 80px; flex-shrink: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                        <img 
                                            v-if="heroSlideModal.form.right_image" 
                                            :src="heroSlideModal.form.right_image" 
                                            alt="Sub Preview" 
                                            style="width: 100%; height: 100%; object-fit: cover;"
                                        />
                                        <span v-else style="font-size: 1.3rem; color: #cbd5e1;">🔍</span>
                                    </div>
                                    <div style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
                                        <label class="btn btn--secondary btn--sm" style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; width: fit-content;">
                                            <span>{{ heroSlideModal.uploadingRight ? 'Uploading...' : '📁 Choose Image File' }}</span>
                                            <input 
                                                type="file" 
                                                accept="image/*" 
                                                @change="(e) => handleHeroImageUpload(e, 'right')" 
                                                style="display: none;" 
                                                :disabled="heroSlideModal.uploadingRight"
                                            />
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="heroSlideModal.form.right_image" 
                                            class="form-input" 
                                            placeholder="Or enter image URL (e.g. /asset/hero-bottle-green-sub.png)" 
                                            style="font-size: 0.82rem; padding: 6px 10px;"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Tag & Script Subtitle -->
                            <div v-if="heroSlideModal.form.display_mode !== 'image_only'" class="responsive-grid-1-1" style="gap: 12px;">
                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Badge / Tag Text</label>
                                    <input
                                        type="text"
                                        v-model="heroSlideModal.form.tag"
                                        class="form-input"
                                        placeholder="e.g. SIGNATURE STRETCHABLE BLOUSE"
                                    />
                                </div>

                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Script / Sub-Heading</label>
                                    <input
                                        type="text"
                                        v-model="heroSlideModal.form.script_text"
                                        class="form-input"
                                        placeholder="e.g. Signature Craftsmanship"
                                    />
                                </div>
                            </div>

                            <!-- Headline / Title -->
                            <div v-if="heroSlideModal.form.display_mode !== 'image_only'" class="form-group" style="margin: 0">
                                <label class="form-label" style="font-weight: bold;">
                                    Headline / Title * <span style="font-weight: normal; font-size: 0.75rem; color: #64748b;">(Use &lt;br&gt; for line break, &lt;span class="highlight"&gt;text&lt;/span&gt; for gold highlight)</span>
                                </label>
                                <input
                                    type="text"
                                    v-model="heroSlideModal.form.title"
                                    class="form-input"
                                    placeholder='e.g. Stretchable Bottle Green Blouse<br><span class="highlight">Peacock & Flute Art</span>'
                                    :required="heroSlideModal.form.display_mode !== 'image_only'"
                                />
                            </div>

                            <!-- Description -->
                            <div v-if="heroSlideModal.form.display_mode !== 'image_only'" class="form-group" style="margin: 0">
                                <label class="form-label" style="font-weight: bold;">Description Text</label>
                                <textarea
                                    v-model="heroSlideModal.form.description"
                                    class="form-input"
                                    rows="2"
                                    placeholder="e.g. Engineered with breathable 4-way cotton lycra, exquisite peacock embroidery..."
                                ></textarea>
                            </div>

                            <!-- CTA Button & Link -->
                            <div class="responsive-grid-1-1" style="gap: 12px;">
                                <div v-if="heroSlideModal.form.display_mode !== 'image_only'" class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">Button Text</label>
                                    <input
                                        type="text"
                                        v-model="heroSlideModal.form.button_text"
                                        class="form-input"
                                        placeholder="e.g. SHOP THIS BLOUSE"
                                    />
                                </div>

                                <div class="form-group" style="margin: 0">
                                    <label class="form-label" style="font-weight: bold;">{{ heroSlideModal.form.display_mode === 'image_only' ? 'Banner Click Redirect URL' : 'Button Redirect URL' }}</label>
                                    <input
                                        type="text"
                                        v-model="heroSlideModal.form.button_link"
                                        class="form-input"
                                        placeholder="e.g. /shop or /products/1"
                                    />
                                </div>
                            </div>

                            <!-- Active Checkbox & Sort Order -->
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-top: 1px solid #f1f5f9;">
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.9rem; font-weight: 600; color: #1e293b;">
                                    <input type="checkbox" v-model="heroSlideModal.form.is_active" style="width: 18px; height: 18px; cursor: pointer;" />
                                    <span>Active on Storefront Hero</span>
                                </label>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span style="font-size: 0.8rem; color: #64748b;">Order:</span>
                                    <input type="number" v-model.number="heroSlideModal.form.sort_order" class="form-input" style="width: 65px; padding: 4px 8px; text-align: center;" />
                                </div>
                            </div>

                        </div>

                        <!-- Footer -->
                        <div style="border-top: 1px solid #e2e8f0; padding: 14px 20px; background: #faf8f5; display: flex; justify-content: flex-end; gap: 10px; flex-shrink: 0;">
                            <button
                                type="button"
                                class="btn btn--secondary"
                                @click="heroSlideModal.isOpen = false"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="btn btn--primary"
                                :disabled="heroSlideModal.submitting"
                            >
                                {{ heroSlideModal.submitting ? 'Saving...' : (heroSlideModal.isEditing ? 'Update Slide' : 'Create Slide') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cinematic Splash Screen Live Test Preview for Admin -->
        <SplashScreen :show="adminSplashTestVisible" @close="adminSplashTestVisible = false" />

        <!-- Luxury Brand Confirmation Modal for Store Branch Removal -->
        <ConfirmModal 
            :is-open="branchConfirmDialog.isOpen"
            type="danger"
            :title="branchConfirmDialog.title"
            :message="branchConfirmDialog.message"
            :sub-message="branchConfirmDialog.subMessage"
            confirm-text="Yes, Remove Branch"
            cancel-text="Cancel"
            @confirm="handleConfirmRemoveAdminBranch"
            @cancel="branchConfirmDialog.isOpen = false"
            @update:is-open="branchConfirmDialog.isOpen = $event"
        />
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import axios from "axios";
import StorefrontAnnouncementBar from "../../components/StorefrontAnnouncementBar.vue";
import SplashScreen from "../../components/SplashScreen.vue";
import FestiveIcon from "../../components/FestiveIcon.vue";
import ConfirmModal from "../../components/ConfirmModal.vue";
import { useAuthStore } from "../../stores/auth";
import { useFestivalStore } from "../../stores/festival";

const authStore = useAuthStore();
const festivalStore = useFestivalStore();
const isSuperAdmin = computed(() => {
    if (!authStore.user) return false;
    return (
        authStore.user.role_id === 1 ||
        (authStore.user.roles && authStore.user.roles.some((r) => r.name === "super_admin"))
    );
});

const availableTabs = computed(() => {
    const tabs = [
        "general",
        "branches",
        "shipping",
        "payment",
        "email",
        "announcement",
        "welcome_gift",
        "reviews",
        "edit_badges",
        "occasions",
        "sku",
    ];
    if (isSuperAdmin.value) {
        tabs.push("hero_slides");
        tabs.push("story_image");
        tabs.push("festival_mode");
    }
    return tabs;
});

const activeTab = ref("general");
const loading = ref(true);
const saving = ref(false);
const successMsg = ref("");

// State Search & Indian States Regions
const stateSearchQuery = ref("");

const INDIAN_STATES_REGIONS = [
    { name: "Tamil Nadu", region: "Southern", isSouth: true },
    { name: "Puducherry", region: "Southern", isSouth: true },
    { name: "Kerala", region: "Southern", isSouth: true },
    { name: "Karnataka", region: "Southern", isSouth: true },
    { name: "Andhra Pradesh", region: "Southern", isSouth: true },
    { name: "Telangana", region: "Southern", isSouth: true },
    { name: "Maharashtra", region: "Western", isSouth: false },
    { name: "Goa", region: "Western", isSouth: false },
    { name: "Gujarat", region: "Western", isSouth: false },
    { name: "Madhya Pradesh", region: "Central", isSouth: false },
    { name: "Chhattisgarh", region: "Central", isSouth: false },
    { name: "Delhi (NCT)", region: "Northern", isSouth: false },
    { name: "Haryana", region: "Northern", isSouth: false },
    { name: "Punjab", region: "Northern", isSouth: false },
    { name: "Rajasthan", region: "Northern", isSouth: false },
    { name: "Uttar Pradesh", region: "Northern", isSouth: false },
    { name: "Uttarakhand", region: "Northern", isSouth: false },
    { name: "Himachal Pradesh", region: "Northern", isSouth: false },
    { name: "Jammu and Kashmir", region: "Northern", isSouth: false },
    { name: "Ladakh", region: "Northern", isSouth: false },
    { name: "Chandigarh", region: "Northern", isSouth: false },
    { name: "West Bengal", region: "Eastern", isSouth: false },
    { name: "Odisha", region: "Eastern", isSouth: false },
    { name: "Bihar", region: "Eastern", isSouth: false },
    { name: "Jharkhand", region: "Eastern", isSouth: false },
    { name: "Assam", region: "North-East", isSouth: false },
    { name: "Sikkim", region: "North-East", isSouth: false },
    { name: "Meghalaya", region: "North-East", isSouth: false },
    { name: "Tripura", region: "North-East", isSouth: false },
    { name: "Manipur", region: "North-East", isSouth: false },
    { name: "Nagaland", region: "North-East", isSouth: false },
    { name: "Mizoram", region: "North-East", isSouth: false },
    { name: "Arunachal Pradesh", region: "North-East", isSouth: false },
    { name: "Andaman and Nicobar Islands", region: "Union Territory", isSouth: false },
    { name: "Dadra and Nagar Haveli and Daman and Diu", region: "Union Territory", isSouth: false },
    { name: "Lakshadweep", region: "Union Territory", isSouth: false },
];

const filteredStatesList = computed(() => {
    if (!stateSearchQuery.value.trim()) return INDIAN_STATES_REGIONS;
    const q = stateSearchQuery.value.toLowerCase().trim();
    return INDIAN_STATES_REGIONS.filter(
        (st) =>
            st.name.toLowerCase().includes(q) ||
            st.region.toLowerCase().includes(q)
    );
});

const applyZonePreset = (zone, rate) => {
    INDIAN_STATES_REGIONS.forEach((st) => {
        if (zone === "south" && st.isSouth) {
            settings.value.shipping.state_rates[st.name] = Number(rate);
        } else if (zone === "rest" && !st.isSouth) {
            settings.value.shipping.state_rates[st.name] = Number(rate);
        } else if (zone === "all") {
            settings.value.shipping.state_rates[st.name] = Number(rate);
        }
    });
};

// Database Announcements State
const announcementFilter = ref("all");
const announcementsList = ref([]);
const announcementMeta = ref({ total: 0, active_count: 0, inactive_count: 0 });

const modal = ref({
    isOpen: false,
    isEditing: false,
    submitting: false,
    form: {
        id: null,
        text: "",
        link: "",
        is_active: true,
        sort_order: 0,
    },
});

// Test Email Dispatch State
const testEmailInput = ref("");
const testingEmail = ref(false);
const testEmailStatus = ref({ show: false, success: false, message: "" });

const handleSendTestEmail = async () => {
    const targetEmail = testEmailInput.value.trim() || (settings.value.email.primary_order_email ? settings.value.email.primary_order_email.trim() : "");
    if (!targetEmail) {
        testEmailStatus.value = {
            show: true,
            success: false,
            message: "⚠️ Please enter a recipient email address to send the test email.",
        };
        return;
    }

    testingEmail.value = true;
    testEmailStatus.value = { show: false, success: false, message: "" };
    try {
        const response = await axios.post("/api/admin/settings/test-email", {
            email: targetEmail,
        });
        testEmailStatus.value = {
            show: true,
            success: true,
            message: response.data.message || `✓ Test email successfully sent to ${targetEmail}!`,
        };
    } catch (err) {
        testEmailStatus.value = {
            show: true,
            success: false,
            message: err.response?.data?.message || "✕ Failed to send test email. Please verify your SMTP parameters.",
        };
    } finally {
        testingEmail.value = false;
    }
};

const settings = ref({
    general: {
        store_name: "",
        contact_email: "",
        contact_phone: "",
        currency: "INR",
        store_address: "",
    },
    shipping: {
        free_shipping_threshold: 1999,
        default_shipping_fee: 100,
        shipping_banner_text: "Free Shipping on orders above ₹1,999",
        dispatch_time_text: "3-5 working days",
        state_rates: {},
    },
    payment: {
        cod_active: true,
        cashfree_active: false,
        cashfree_app_id: "",
        cashfree_secret_key: "",
        cashfree_environment: "sandbox",
    },
    email: {
        order_notification_enabled: true,
        primary_order_email: "",
        additional_order_emails: "",
        daily_payment_report_enabled: true,
        daily_payment_report_time: "08:30",
        daily_payment_report_recipients: "",
        daily_payment_report_cc: "",
        smtp_host: "",
        smtp_port: 587,
        smtp_username: "",
        smtp_password: "",
        sender_name: "",
        sender_email: "",
    },
    announcement: {
        config: {
            is_enabled: true,
            mode: "slide",
            speed: 10,
            background_color: "#6E1F3A",
            text_color: "#FFFFFF",
            is_sticky: true,
        },
    },
    welcome_gift: {
        is_enabled: true,
        diwali_reveal_enabled: true,
        coupon_code: "WELCOME10",
        discount_text: "Enjoy 10% OFF",
        title: "A Little Diwali Magic",
        subtitle: "A festive surprise is waiting for you.",
    },
    reviews: {
        login_required: true,
        verified_purchase_required: true,
        delivered_order_required: true,
        one_review_per_product: true,
        review_window_days: 0,
        admin_approval_required: true,
        customer_editing_allowed: true,
        customer_deletion_allowed: true,
        customer_images_allowed: true,
        max_images_per_review: 4,
        max_image_size_kb: 200,
    },
    edit_badges: {
        maya_sree_edit_badges: [
            { id: 'NEW_ARRIVALS', label: 'New Arrivals', active: true, type: 'new_arrival' },
            { id: 'BEST_SELLERS', label: 'Best Sellers', active: true, type: 'bestseller' },
            { id: 'TRENDING', label: 'Trending', active: true, type: 'featured' },
            { id: 'PREMIUM_COLLECTION', label: 'Premium Collection', active: true, type: 'badge', badge_name: 'Premium Collection' },
            { id: 'DESIGNER', label: 'Designer', active: true, type: 'badge', badge_name: 'Designer' },
            { id: 'EMBROIDERED', label: 'Embroidered', active: true, type: 'badge', badge_name: 'Embroidered' },
            { id: 'MIRROR_WORK', label: 'Mirror Work', active: true, type: 'badge', badge_name: 'Mirror Work' },
            { id: 'STONE_WORK', label: 'Stone Work', active: true, type: 'badge', badge_name: 'Stone Work' },
            { id: 'FLORAL_COLLECTION', label: 'Floral Collection', active: true, type: 'badge', badge_name: 'Floral Collection' },
            { id: 'TEMPLE_COLLECTION', label: 'Temple Collection', active: true, type: 'badge', badge_name: 'Temple Collection' }
        ]
    },
    sku: {
        brand_prefix: "MSF",
        separator: "-",
        pattern: "{BRAND}-{CAT}-{STYLE}-{COLOR}-{SIZE}",
        style_seq_padding: 4,
        next_style_seq: 126,
        category_code_length: 3,
        color_code_length: 3,
        fallback_color: "GEN",
        fallback_size: "FS",
        auto_generate_on_create: true,
        uppercase: true,
    }
});

const defaultEditBadges = [
    { id: 'NEW_ARRIVALS', label: 'New Arrivals', active: true, type: 'new_arrival' },
    { id: 'BEST_SELLERS', label: 'Best Sellers', active: true, type: 'bestseller' },
    { id: 'TRENDING', label: 'Trending', active: true, type: 'featured' },
    { id: 'PREMIUM_COLLECTION', label: 'Premium Collection', active: true, type: 'badge', badge_name: 'Premium Collection' },
    { id: 'DESIGNER', label: 'Designer', active: true, type: 'badge', badge_name: 'Designer' },
    { id: 'EMBROIDERED', label: 'Embroidered', active: true, type: 'badge', badge_name: 'Embroidered' },
    { id: 'MIRROR_WORK', label: 'Mirror Work', active: true, type: 'badge', badge_name: 'Mirror Work' },
    { id: 'STONE_WORK', label: 'Stone Work', active: true, type: 'badge', badge_name: 'Stone Work' },
    { id: 'FLORAL_COLLECTION', label: 'Floral Collection', active: true, type: 'badge', badge_name: 'Floral Collection' },
    { id: 'TEMPLE_COLLECTION', label: 'Temple Collection', active: true, type: 'badge', badge_name: 'Temple Collection' }
];

// Section Badges Database Table State
const badgeFilter = ref("all");
const sectionBadgesList = ref([]);
const sectionBadgeMeta = ref({ total: 0, active_count: 0, inactive_count: 0 });

const activeBadgesPreview = computed(() => {
    return sectionBadgesList.value.filter((b) => b.is_active);
});

const badgeModal = ref({
    isOpen: false,
    isEditing: false,
    submitting: false,
    form: {
        id: null,
        title: "",
        filter_type: "badge",
        badge_key: "",
        sort_order: 1,
        is_active: true,
    },
});

const fetchSectionBadgesList = async () => {
    try {
        const response = await axios.get("/api/admin/section-badges", {
            params: { status: badgeFilter.value },
        });
        if (response.data && response.data.success) {
            sectionBadgesList.value = response.data.data || [];
            if (response.data.meta) {
                sectionBadgeMeta.value = response.data.meta;
            }
        }
    } catch (err) {
        console.error("Failed to load section badges database table:", err);
    }
};

const setBadgeFilter = (filter) => {
    badgeFilter.value = filter;
    fetchSectionBadgesList();
};

const toggleSectionBadgeActive = async (badge) => {
    try {
        const response = await axios.patch(`/api/admin/section-badges/${badge.id}/toggle`);
        if (response.data && response.data.success) {
            await fetchSectionBadgesList();
        }
    } catch (err) {
        console.error("Failed to toggle section badge status:", err);
        alert("Failed to update badge status");
    }
};

const openAddBadgeModal = () => {
    badgeModal.value = {
        isOpen: true,
        isEditing: false,
        submitting: false,
        form: {
            id: null,
            title: "",
            filter_type: "badge",
            badge_key: "",
            sort_order: sectionBadgesList.value.length + 1,
            is_active: true,
        },
    };
};

const openEditBadgeModal = (badge) => {
    badgeModal.value = {
        isOpen: true,
        isEditing: true,
        submitting: false,
        form: {
            id: badge.id,
            title: badge.title,
            filter_type: badge.filter_type || "badge",
            badge_key: badge.badge_key || "",
            sort_order: badge.sort_order || 1,
            is_active: !!badge.is_active,
        },
    };
};

const submitBadgeModal = async () => {
    if (!badgeModal.value.form.title.trim()) return;
    badgeModal.value.submitting = true;
    try {
        if (badgeModal.value.isEditing) {
            await axios.put(`/api/admin/section-badges/${badgeModal.value.form.id}`, badgeModal.value.form);
        } else {
            await axios.post("/api/admin/section-badges", badgeModal.value.form);
        }
        badgeModal.value.isOpen = false;
        await fetchSectionBadgesList();
    } catch (err) {
        console.error("Failed to save section badge:", err);
        alert(err.response?.data?.message || "Failed to save section badge");
    } finally {
        badgeModal.value.submitting = false;
    }
};

const deleteSectionBadge = async (badge) => {
    if (!confirm(`Are you sure you want to delete badge: "${badge.title}"?`)) {
        return;
    }
    try {
        await axios.delete(`/api/admin/section-badges/${badge.id}`);
        await fetchSectionBadgesList();
    } catch (err) {
        console.error("Failed to delete section badge:", err);
        alert("Failed to delete badge");
    }
};

const moveSectionBadge = async (index, direction) => {
    const list = [...sectionBadgesList.value];
    const targetIndex = index + direction;
    if (targetIndex < 0 || targetIndex >= list.length) return;
    
    const [moved] = list.splice(index, 1);
    list.splice(targetIndex, 0, moved);

    const orders = list.map((item, idx) => ({
        id: item.id,
        sort_order: idx + 1,
    }));

    try {
        await axios.post("/api/admin/section-badges/reorder", { orders });
        await fetchSectionBadgesList();
    } catch (err) {
        console.error("Failed to reorder badges:", err);
    }
};

// Shop By Occasions Database Table State
const occasionFilter = ref("all");
const occasionsList = ref([]);
const occasionMeta = ref({ total: 0, active_count: 0, inactive_count: 0 });

const activeOccasionsPreview = computed(() => {
    return occasionsList.value.filter((o) => o.is_active);
});

const presetOccasionImages = [
    { url: '/asset/occasion/wedding-Collection.png', label: 'Wedding' },
    { url: '/asset/occasion/wedding-guest.png', label: 'Guest' },
    { url: '/asset/occasion/festival-collection.png', label: 'Festival' },
    { url: '/asset/occasion/temple-collection.png', label: 'Temple' },
    { url: '/asset/occasion/family-function.png', label: 'Family' },
    { url: '/asset/occasion/Party-wear.png', label: 'Party' },
    { url: '/asset/occasion/office-wear.png', label: 'Office' },
    { url: '/asset/occasion/daily-wear.png', label: 'Daily' },
];

const occasionModal = ref({
    isOpen: false,
    isEditing: false,
    submitting: false,
    form: {
        id: null,
        name: "",
        slug: "",
        image_url: "/asset/occasion/wedding-Collection.png",
        subtitle: "",
        sort_order: 1,
        is_active: true,
    },
});

const fetchOccasionsList = async () => {
    try {
        const response = await axios.get("/api/admin/occasions", {
            params: { status: occasionFilter.value },
        });
        if (response.data && response.data.success) {
            occasionsList.value = response.data.data || [];
            if (response.data.meta) {
                occasionMeta.value = response.data.meta;
            }
        }
    } catch (err) {
        console.error("Failed to load occasions database table:", err);
    }
};

const setOccasionFilter = (filter) => {
    occasionFilter.value = filter;
    fetchOccasionsList();
};

const occasionImageInput = ref(null);
const uploadingOccasionImage = ref(false);

const handleOccasionImageUpload = async (event) => {
    const file = event.target?.files?.[0];
    if (!file) return;

    uploadingOccasionImage.value = true;
    const formData = new FormData();
    formData.append("image", file);

    try {
        const response = await axios.post("/api/admin/occasions/upload-image", formData, {
            headers: {
                "Content-Type": "multipart/form-data",
            },
        });

        if (response.data && response.data.success && response.data.data?.url) {
            occasionModal.value.form.image_url = response.data.data.url;
        }
    } catch (err) {
        console.error("Failed to upload occasion image:", err);
        alert(err.response?.data?.message || "Failed to upload image. Please try again.");
    } finally {
        uploadingOccasionImage.value = false;
        if (event.target) {
            event.target.value = "";
        }
    }
};

const toggleOccasionActive = async (occ) => {
    try {
        const response = await axios.patch(`/api/admin/occasions/${occ.id}/toggle`);
        if (response.data && response.data.success) {
            await fetchOccasionsList();
        }
    } catch (err) {
        console.error("Failed to toggle occasion status:", err);
        alert("Failed to update occasion status");
    }
};

const openAddOccasionModal = () => {
    occasionModal.value = {
        isOpen: true,
        isEditing: false,
        submitting: false,
        form: {
            id: null,
            name: "",
            slug: "",
            image_url: "/asset/occasion/wedding-Collection.png",
            subtitle: "",
            sort_order: occasionsList.value.length + 1,
            is_active: true,
        },
    };
};

const openEditOccasionModal = (occ) => {
    occasionModal.value = {
        isOpen: true,
        isEditing: true,
        submitting: false,
        form: {
            id: occ.id,
            name: occ.name,
            slug: occ.slug || "",
            image_url: occ.image_url || "/asset/occasion/wedding-Collection.png",
            subtitle: occ.subtitle || "",
            sort_order: occ.sort_order || 1,
            is_active: !!occ.is_active,
        },
    };
};

const submitOccasionModal = async () => {
    if (!occasionModal.value.form.name.trim()) return;
    occasionModal.value.submitting = true;
    try {
        if (occasionModal.value.isEditing) {
            await axios.put(`/api/admin/occasions/${occasionModal.value.form.id}`, occasionModal.value.form);
        } else {
            await axios.post("/api/admin/occasions", occasionModal.value.form);
        }
        occasionModal.value.isOpen = false;
        await fetchOccasionsList();
    } catch (err) {
        console.error("Failed to save occasion:", err);
        alert(err.response?.data?.message || "Failed to save occasion");
    } finally {
        occasionModal.value.submitting = false;
    }
};

const deleteOccasion = async (occ) => {
    if (!confirm(`Are you sure you want to delete occasion: "${occ.name}"?`)) {
        return;
    }
    try {
        await axios.delete(`/api/admin/occasions/${occ.id}`);
        await fetchOccasionsList();
    } catch (err) {
        console.error("Failed to delete occasion:", err);
        alert("Failed to delete occasion");
    }
};

const moveOccasion = async (index, direction) => {
    const list = [...occasionsList.value];
    const targetIndex = index + direction;
    if (targetIndex < 0 || targetIndex >= list.length) return;
    
    const [moved] = list.splice(index, 1);
    list.splice(targetIndex, 0, moved);

    const orders = list.map((item, idx) => ({
        id: item.id,
        sort_order: idx + 1,
    }));

    try {
        await axios.post("/api/admin/occasions/reorder", { orders });
        await fetchOccasionsList();
    } catch (err) {
        console.error("Failed to reorder occasions:", err);
    }
};

const adminPreviewRevealed = ref(false);

const getCouponStatus = (c) => {
    if (!c.is_active) return { label: 'Inactive', color: '#b91c1c', bg: '#fef2f2', eligible: false };
    if (c.starts_at && new Date(c.starts_at) > new Date()) return { label: 'Scheduled', color: '#d97706', bg: '#fffbeb', eligible: false };
    if (c.expires_at && new Date(c.expires_at) < new Date()) return { label: 'Expired', color: '#b91c1c', bg: '#fef2f2', eligible: false };
    if (c.max_uses_total && c.times_used >= c.max_uses_total) return { label: 'Usage Limit Reached', color: '#b91c1c', bg: '#fef2f2', eligible: false };
    return { label: 'Active & Eligible', color: '#047857', bg: '#ecfdf5', eligible: true };
};

const selectedCouponInfo = computed(() => {
    const code = (settings.value.welcome_gift.coupon_code || '').toUpperCase().trim();
    if (!code) return null;
    const found = availableCoupons.value.find(c => c.code && c.code.toUpperCase() === code);
    if (!found) return null;
    return {
        ...found,
        status: getCouponStatus(found)
    };
});

const availableCoupons = ref([]);
const fetchCoupons = async () => {
    try {
        const response = await axios.get("/api/admin/coupons", {
            params: {
                per_page: 100
            }
        });
        if (response.data && response.data.data) {
            availableCoupons.value = response.data.data;
        }
    } catch (err) {
        console.error("Failed to load coupons list from Coupon Master:", err);
    }
};

const onCouponSelect = () => {
    const selected = availableCoupons.value.find(
        (c) => c.code === settings.value.welcome_gift.coupon_code
    );
    if (selected) {
        const val = parseFloat(selected.value);
        if (selected.type === "percentage") {
            settings.value.welcome_gift.discount_text = `Enjoy ${val}% OFF`;
        } else if (selected.type === "flat") {
            settings.value.welcome_gift.discount_text = `Enjoy Flat ₹${val} OFF`;
        } else if (selected.type === "free_shipping") {
            settings.value.welcome_gift.discount_text = "Enjoy Free Shipping";
        }
    }
};

const fetchAnnouncementsList = async () => {
    try {
        const response = await axios.get("/api/admin/announcements", {
            params: { status: announcementFilter.value }
        });
        if (response.data && response.data.success) {
            announcementsList.value = response.data.data || [];
            if (response.data.meta) {
                announcementMeta.value = response.data.meta;
            }
        }
    } catch (err) {
        console.error("Failed to load announcements database table:", err);
    }
};

const setAnnouncementFilter = (filter) => {
    announcementFilter.value = filter;
    fetchAnnouncementsList();
};

const toggleAnnouncementActive = async (item) => {
    try {
        const response = await axios.patch(`/api/admin/announcements/${item.id}/toggle`);
        if (response.data && response.data.success) {
            await fetchAnnouncementsList();
        }
    } catch (err) {
        console.error("Failed to toggle announcement status:", err);
        alert("Failed to update status");
    }
};

const formatReportTimeDisplay = (timeStr) => {
    if (!timeStr) return "08:30 AM";
    const parts = timeStr.split(":");
    if (parts.length >= 2) {
        let hour = parseInt(parts[0], 10);
        const min = parts[1];
        const ampm = hour >= 12 ? "PM" : "AM";
        hour = hour % 12;
        hour = hour ? hour : 12;
        const strHour = hour < 10 ? "0" + hour : hour;
        return `${strHour}:${min} ${ampm}`;
    }
    return timeStr;
};

const openAddModal = () => {
    modal.value = {
        isOpen: true,
        isEditing: false,
        submitting: false,
        form: {
            id: null,
            text: "",
            link: "",
            is_active: true,
            sort_order: announcementsList.value.length + 1,
        },
    };
};

const openEditModal = (item) => {
    modal.value = {
        isOpen: true,
        isEditing: true,
        submitting: false,
        form: {
            id: item.id,
            text: item.text,
            link: item.link || "",
            is_active: item.is_active,
            sort_order: item.sort_order || 0,
        },
    };
};

const submitModal = async () => {
    if (!modal.value.form.text.trim()) return;
    modal.value.submitting = true;
    try {
        if (modal.value.isEditing) {
            await axios.put(`/api/admin/announcements/${modal.value.form.id}`, modal.value.form);
        } else {
            await axios.post("/api/admin/announcements", modal.value.form);
        }
        modal.value.isOpen = false;
        await fetchAnnouncementsList();
    } catch (err) {
        console.error("Failed to save announcement:", err);
        alert("Failed to save announcement");
    } finally {
        modal.value.submitting = false;
    }
};

const deleteAnnouncement = async (item) => {
    if (!confirm(`Are you sure you want to delete this announcement:\n"${item.text}"?`)) {
        return;
    }
    try {
        await axios.delete(`/api/admin/announcements/${item.id}`);
        await fetchAnnouncementsList();
    } catch (err) {
        console.error("Failed to delete announcement:", err);
        alert("Failed to delete announcement");
    }
};

const fetchSettings = async () => {
    loading.value = true;
    try {
        const response = await axios.get("/api/admin/settings");
        if (response.data && response.data.success) {
            const data = response.data.data;

            if (data.general)
                settings.value.general = {
                    ...settings.value.general,
                    ...data.general,
                };
            if (data.shipping) {
                settings.value.shipping = {
                    free_shipping_threshold:
                        data.shipping.free_shipping_threshold !== undefined
                            ? Number(data.shipping.free_shipping_threshold)
                            : 1999,
                    default_shipping_fee:
                        data.shipping.default_shipping_fee !== undefined
                            ? Number(data.shipping.default_shipping_fee)
                            : 100,
                    shipping_banner_text:
                        data.shipping.shipping_banner_text ||
                        "Free Shipping on orders above ₹1,999",
                    dispatch_time_text:
                        data.shipping.dispatch_time_text ||
                        "3-5 working days",
                    state_rates:
                        typeof data.shipping.state_rates === "object" &&
                        data.shipping.state_rates !== null
                            ? { ...data.shipping.state_rates }
                            : {},
                };
            }
            if (data.payment) {
                settings.value.payment = {
                    ...settings.value.payment,
                    ...data.payment,
                    cod_active: filterBool(data.payment.cod_active),
                    cashfree_active: filterBool(data.payment.cashfree_active),
                    cashfree_environment: data.payment.cashfree_environment || "sandbox",
                };
            }
            if (data.email) {
                settings.value.email = {
                    ...settings.value.email,
                    ...data.email,
                    order_notification_enabled: data.email.order_notification_enabled !== undefined
                        ? filterBool(data.email.order_notification_enabled)
                        : true,
                    primary_order_email: data.email.primary_order_email || "",
                    additional_order_emails: data.email.additional_order_emails || "",
                    daily_payment_report_enabled: data.email.daily_payment_report_enabled !== undefined
                        ? filterBool(data.email.daily_payment_report_enabled)
                        : true,
                    daily_payment_report_time: data.email.daily_payment_report_time || "08:30",
                    daily_payment_report_recipients: data.email.daily_payment_report_recipients || "",
                    daily_payment_report_cc: data.email.daily_payment_report_cc || "",
                    smtp_host: data.email.smtp_host || "",
                    smtp_port: data.email.smtp_port ? Number(data.email.smtp_port) : 587,
                    smtp_username: data.email.smtp_username || "",
                    smtp_password: data.email.smtp_password || "",
                    sender_name: data.email.sender_name || "",
                    sender_email: data.email.sender_email || "",
                };
            }

            if (data.announcement && data.announcement.config) {
                settings.value.announcement.config = {
                    is_enabled: data.announcement.config.is_enabled !== false,
                    mode: data.announcement.config.mode || "slide",
                    speed: data.announcement.config.speed !== undefined
                        ? parseInt(data.announcement.config.speed)
                        : 10,
                    background_color: data.announcement.config.background_color || "#6E1F3A",
                    text_color: data.announcement.config.text_color || "#FFFFFF",
                    is_sticky: data.announcement.config.is_sticky !== false,
                };
            }

            if (data.welcome_gift) {
                settings.value.welcome_gift = {
                    ...settings.value.welcome_gift,
                    ...data.welcome_gift,
                    is_enabled: filterBool(data.welcome_gift.is_enabled),
                    diwali_reveal_enabled: data.welcome_gift.diwali_reveal_enabled !== undefined
                        ? filterBool(data.welcome_gift.diwali_reveal_enabled)
                        : true,
                    coupon_code: data.welcome_gift.coupon_code || "SAVE5",
                    discount_text: data.welcome_gift.discount_text || "Enjoy 10% OFF",
                    title: data.welcome_gift.title || "A Little Diwali Magic",
                    subtitle: data.welcome_gift.subtitle || "A festive surprise is waiting for you.",
                };
            }

            if (data.reviews) {
                settings.value.reviews = {
                    ...settings.value.reviews,
                    ...data.reviews,
                    login_required: filterBool(data.reviews.login_required),
                    verified_purchase_required: filterBool(data.reviews.verified_purchase_required),
                    delivered_order_required: filterBool(data.reviews.delivered_order_required),
                    one_review_per_product: filterBool(data.reviews.one_review_per_product),
                    admin_approval_required: filterBool(data.reviews.admin_approval_required),
                    customer_editing_allowed: filterBool(data.reviews.customer_editing_allowed),
                    customer_deletion_allowed: filterBool(data.reviews.customer_deletion_allowed),
                    customer_images_allowed: filterBool(data.reviews.customer_images_allowed),
                    review_window_days: data.reviews.review_window_days !== undefined
                        ? Number(data.reviews.review_window_days)
                        : 0,
                    max_images_per_review: data.reviews.max_images_per_review !== undefined
                        ? Number(data.reviews.max_images_per_review)
                        : 4,
                    max_image_size_kb: data.reviews.max_image_size_kb !== undefined
                        ? Number(data.reviews.max_image_size_kb)
                        : 200,
                };
            }

            if (data.edit_badges && data.edit_badges.maya_sree_edit_badges) {
                const loadedBadges = typeof data.edit_badges.maya_sree_edit_badges === 'string'
                    ? JSON.parse(data.edit_badges.maya_sree_edit_badges)
                    : data.edit_badges.maya_sree_edit_badges;
                if (Array.isArray(loadedBadges) && loadedBadges.length > 0) {
                    settings.value.edit_badges.maya_sree_edit_badges = loadedBadges;
                }
            }

            if (data.sku) {
                settings.value.sku = {
                    brand_prefix: data.sku.brand_prefix || "MSF",
                    separator: data.sku.separator !== undefined ? data.sku.separator : "-",
                    pattern: data.sku.pattern || "{BRAND}-{CAT}-{STYLE}-{COLOR}-{SIZE}",
                    style_seq_padding: data.sku.style_seq_padding !== undefined ? Number(data.sku.style_seq_padding) : 4,
                    next_style_seq: data.sku.next_style_seq !== undefined ? Number(data.sku.next_style_seq) : 126,
                    category_code_length: data.sku.category_code_length !== undefined ? Number(data.sku.category_code_length) : 3,
                    color_code_length: data.sku.color_code_length !== undefined ? Number(data.sku.color_code_length) : 3,
                    fallback_color: data.sku.fallback_color || "GEN",
                    fallback_size: data.sku.fallback_size || "FS",
                    auto_generate_on_create: data.sku.auto_generate_on_create !== undefined ? filterBool(data.sku.auto_generate_on_create) : true,
                    uppercase: data.sku.uppercase !== undefined ? filterBool(data.sku.uppercase) : true,
                };
            } else {
                try {
                    const skuRes = await axios.get("/api/admin/sku/config");
                    if (skuRes.data && skuRes.data.success && skuRes.data.data) {
                        settings.value.sku = { ...settings.value.sku, ...skuRes.data.data };
                    }
                } catch (_) {
                    // Ignore fallback failure
                }
            }
        }
    } catch (err) {
        console.error("Failed to load store settings:", err);
    } finally {
        loading.value = false;
    }
};

const filterBool = (val) => {
    if (typeof val === "boolean") return val;
    return val === "1" || val === 1 || val === "true";
};

// Store Branches State (Maya Sree Fashion Network)
const adminBranchesList = ref([
    {
        id: 'tiruppur-boutique',
        name: 'Maya Sree Fashion - Flagship Boutique & Studio',
        branch_tag: 'Flagship Boutique',
        address: 'No. 4, Seenivasa Nagar 2nd Street, Solipalayam, Tiruppur – 641652',
        city: 'Tiruppur',
        state: 'Tamil Nadu',
        postal_code: '641652',
        country: 'India',
        phone: '+91 99442 85102',
        email: 'sales@mayasreefashion.com',
        working_hours: 'Mon – Sat: 9:30 AM – 8:00 PM | Sun: 10:00 AM – 2:00 PM',
        map_embed_url: 'https://maps.google.com/maps?q=Solipalayam+Tiruppur+Tamil+Nadu&t=&z=15&ie=UTF8&iwloc=&output=embed',
        map_url: 'https://maps.google.com/?q=Solipalayam+Tiruppur+Tamil+Nadu',
        is_primary: true,
    },
    {
        id: 'tiruppur-factory',
        name: 'Maya Sree Fashion - Design & Weaving Unit',
        branch_tag: 'Manufacturing Unit',
        address: 'SF No. 128/2, Solipalayam Industrial Area, Tiruppur – 641652',
        city: 'Tiruppur',
        state: 'Tamil Nadu',
        postal_code: '641652',
        country: 'India',
        phone: '+91 99442 85103',
        email: 'production@mayasreefashion.com',
        working_hours: 'Mon – Sat: 8:30 AM – 7:00 PM | Sun: Closed',
        map_embed_url: 'https://maps.google.com/maps?q=Solipalayam+Industrial+Area+Tiruppur&t=&z=15&ie=UTF8&iwloc=&output=embed',
        map_url: 'https://maps.google.com/?q=Solipalayam+Industrial+Area+Tiruppur',
        is_primary: false,
    },
    {
        id: 'coimbatore-wholesale',
        name: 'Maya Sree Fashion - Wholesale Experience Center',
        branch_tag: 'Wholesale & B2B Hub',
        address: 'Avinashi Road, Near Hope College, Peelamedu, Coimbatore – 641004',
        city: 'Coimbatore',
        state: 'Tamil Nadu',
        postal_code: '641004',
        country: 'India',
        phone: '+91 99442 85104',
        email: 'wholesale@mayasreefashion.com',
        working_hours: 'Mon – Sat: 10:00 AM – 8:00 PM | Sun: 11:00 AM – 6:00 PM',
        map_embed_url: 'https://maps.google.com/maps?q=Avinashi+Road+Peelamedu+Coimbatore&t=&z=15&ie=UTF8&iwloc=&output=embed',
        map_url: 'https://maps.google.com/?q=Avinashi+Road+Peelamedu+Coimbatore',
        is_primary: false,
    },
]);

const fetchAdminBranches = async () => {
    try {
        const res = await axios.get('/api/storefront/branches');
        if (res.data && res.data.success && Array.isArray(res.data.data) && res.data.data.length > 0) {
            adminBranchesList.value = res.data.data;
        }
    } catch (e) {
        // Fallback default
    }
};

const addAdminBranch = () => {
    adminBranchesList.value.push({
        id: 'branch-' + Date.now(),
        name: 'Maya Sree Fashion - New Branch',
        branch_tag: 'Store Branch',
        address: '',
        city: '',
        state: 'Tamil Nadu',
        postal_code: '',
        country: 'India',
        phone: '+91 99442 85102',
        email: 'sales@mayasreefashion.com',
        working_hours: 'Mon – Sat: 9:30 AM – 7:30 PM',
        map_embed_url: '',
        map_url: '',
        is_primary: false,
    });
};

const branchConfirmDialog = ref({
    isOpen: false,
    title: 'Remove Store Branch?',
    message: '',
    subMessage: 'This branch will be deleted from Maya Sree Fashion once you save all settings.',
    targetIndex: null
});

const askRemoveAdminBranch = (idx) => {
    const branch = adminBranchesList.value[idx];
    const branchName = branch?.name || `Branch #${idx + 1}`;
    branchConfirmDialog.value = {
        isOpen: true,
        title: 'Remove Store Branch?',
        message: `Are you sure you want to remove "${branchName}"?`,
        subMessage: 'This branch will be permanently removed once you save all settings.',
        targetIndex: idx
    };
};

const handleConfirmRemoveAdminBranch = () => {
    if (branchConfirmDialog.value.targetIndex !== null && branchConfirmDialog.value.targetIndex >= 0) {
        adminBranchesList.value.splice(branchConfirmDialog.value.targetIndex, 1);
    }
    branchConfirmDialog.value.isOpen = false;
    branchConfirmDialog.value.targetIndex = null;
};

const saveSettings = async () => {
    saving.value = true;
    successMsg.value = "";
    try {
        if (adminBranchesList.value.length > 0) {
            await axios.post('/api/settings/branches', {
                branches: adminBranchesList.value,
            });
        }
        const payload = {
            settings: {
                general: { ...settings.value.general },
                shipping: {
                    free_shipping_threshold: Number(settings.value.shipping.free_shipping_threshold || 1999),
                    default_shipping_fee: Number(settings.value.shipping.default_shipping_fee || 100),
                    shipping_banner_text: settings.value.shipping.shipping_banner_text,
                    dispatch_time_text: settings.value.shipping.dispatch_time_text,
                    state_rates: { ...settings.value.shipping.state_rates },
                },
                payment: {
                    ...settings.value.payment,
                    cod_active: settings.value.payment.cod_active ? "1" : "0",
                    cashfree_active: settings.value.payment.cashfree_active
                        ? "1"
                        : "0",
                },
                email: {
                    ...settings.value.email,
                    order_notification_enabled: settings.value.email.order_notification_enabled ? "1" : "0",
                    daily_payment_report_enabled: settings.value.email.daily_payment_report_enabled ? "1" : "0",
                    daily_payment_report_time: settings.value.email.daily_payment_report_time || "08:30",
                    daily_payment_report_recipients: settings.value.email.daily_payment_report_recipients || "",
                    daily_payment_report_cc: settings.value.email.daily_payment_report_cc || "",
                    smtp_port: Number(settings.value.email.smtp_port || 587),
                },
                announcement: {
                    config: { ...settings.value.announcement.config },
                },
                welcome_gift: {
                    ...settings.value.welcome_gift,
                    is_enabled: settings.value.welcome_gift.is_enabled ? "1" : "0",
                    diwali_reveal_enabled: settings.value.welcome_gift.diwali_reveal_enabled ? "1" : "0",
                },
                reviews: {
                    ...settings.value.reviews,
                },
                edit_badges: {
                    maya_sree_edit_badges: settings.value.edit_badges.maya_sree_edit_badges,
                },
                sku: {
                    brand_prefix: (settings.value.sku.brand_prefix || "MSF").trim(),
                    separator: settings.value.sku.separator ?? "-",
                    pattern: (settings.value.sku.pattern || "{BRAND}-{CAT}-{STYLE}-{COLOR}-{SIZE}").trim(),
                    style_seq_padding: Number(settings.value.sku.style_seq_padding || 4),
                    next_style_seq: Number(settings.value.sku.next_style_seq || 126),
                    category_code_length: Number(settings.value.sku.category_code_length || 3),
                    color_code_length: Number(settings.value.sku.color_code_length || 3),
                    fallback_color: (settings.value.sku.fallback_color || "GEN").trim(),
                    fallback_size: (settings.value.sku.fallback_size || "FS").trim(),
                    auto_generate_on_create: settings.value.sku.auto_generate_on_create ? "1" : "0",
                    uppercase: settings.value.sku.uppercase ? "1" : "0",
                },
            },
        };

        const response = await axios.post("/api/admin/settings/batch", payload);
        if (response.data && response.data.success) {
            let msg = "✓ Store settings updated successfully!";
            if (response.data.warnings && response.data.warnings.length > 0) {
                msg += "\n\n⚠️ Coupon Warnings:\n• " + response.data.warnings.join("\n• ");
            }
            successMsg.value = msg;
            setTimeout(() => {
                successMsg.value = "";
            }, 6000);
            await fetchSettings();
        }
    } catch (err) {
        console.error("Failed to save settings:", err);
        alert(
            err.response?.data?.message ||
                "Failed to save store configurations",
        );
    } finally {
        saving.value = false;
    }
};

// SKU Live Preview & Read-Only Audit Helpers
const skuLivePreview = computed(() => {
    const cfg = settings.value.sku || {};
    const sep = cfg.separator ?? "-";
    const pattern = (cfg.pattern || "{BRAND}-{CAT}-{STYLE}-{COLOR}-{SIZE}").replace(/-/g, sep);
    const pad = Math.max(2, Math.min(8, Number(cfg.style_seq_padding || 4)));
    const seq = String(Number(cfg.next_style_seq || 126)).padStart(pad, "0");
    const catLen = Math.max(2, Math.min(6, Number(cfg.category_code_length || 3)));
    const colLen = Math.max(2, Math.min(6, Number(cfg.color_code_length || 3)));

    const catSample = "FRN".slice(0, catLen).padEnd(catLen, "X");
    const colSample = "MRN".slice(0, colLen).padEnd(colLen, "X");
    const brandSample = (cfg.brand_prefix || "MSF").replace(/[^A-Za-z0-9]/g, "");

    let preview = pattern
        .replace("{BRAND}", brandSample)
        .replace("{CAT}", catSample)
        .replace("{STYLE}", seq)
        .replace("{COLOR}", colSample)
        .replace("{SIZE}", "3436");

    return cfg.uppercase !== false ? preview.toUpperCase() : preview;
});

const skuAuditRows = ref([]);
const skuAuditLoading = ref(false);
const skuStandardizing = ref(false);
const skuAuditSearch = ref("");
const skuAuditSummary = ref({ total: 0, standardized: 0, legacy: 0 });

const filteredSkuAuditRows = computed(() => {
    const q = skuAuditSearch.value.trim().toLowerCase();
    if (!q) return skuAuditRows.value;
    return skuAuditRows.value.filter(
        (r) =>
            (r.product_name || "").toLowerCase().includes(q) ||
            (r.category_name || "").toLowerCase().includes(q) ||
            (r.current_sku || "").toLowerCase().includes(q) ||
            (r.recommended_sku || "").toLowerCase().includes(q) ||
            (r.color || "").toLowerCase().includes(q) ||
            (r.size || "").toLowerCase().includes(q)
    );
});

const fetchSkuAudit = async () => {
    skuAuditLoading.value = true;
    try {
        const res = await axios.get("/api/admin/sku/audit");
        if (res.data && res.data.success) {
            skuAuditRows.value = res.data.data || [];
            skuAuditSummary.value = res.data.summary || { total: 0, standardized: 0, legacy: 0 };
        }
    } catch (err) {
        console.error("Failed to fetch SKU audit:", err);
        alert("Failed to load existing SKU list.");
    } finally {
        skuAuditLoading.value = false;
    }
};

const downloadSkuAuditCsv = () => {
    const headers = ["Variant ID", "Product ID", "Product Name", "Category", "Color", "Size", "Current SKU", "Recommended SKU", "Status"];
    const escapeCsv = (val) => `"${String(val ?? "").replace(/"/g, '""')}"`;
    const lines = [
        headers.join(","),
        ...filteredSkuAuditRows.value.map((r) =>
            [
                r.variant_id,
                r.product_id,
                escapeCsv(r.product_name),
                escapeCsv(r.category_name),
                escapeCsv(r.color),
                escapeCsv(r.size),
                escapeCsv(r.current_sku),
                escapeCsv(r.recommended_sku),
                r.matches_standard ? "Standard" : "Legacy",
            ].join(",")
        ),
    ];
    const blob = new Blob([lines.join("\n")], { type: "text/csv;charset=utf-8;" });
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url;
    a.download = `maya_sree_sku_audit_${new Date().toISOString().slice(0, 10)}.csv`;
    a.click();
    URL.revokeObjectURL(url);
};

const applySkuStandardization = async () => {
    const legacyCount = skuAuditSummary.value.legacy || 0;
    if (legacyCount === 0) return;

    if (!confirm(`This will save ${legacyCount} existing SKUs into old_sku and update them to the standardized format. Continue?`)) {
        return;
    }

    skuStandardizing.value = true;
    try {
        const res = await axios.post("/api/admin/sku/standardize");
        if (res.data && res.data.success) {
            successMsg.value = `✓ ${res.data.message}`;
            await fetchSkuAudit();
            await fetchSettings();
        }
    } catch (err) {
        console.error("Failed to standardize SKUs:", err);
        alert(err.response?.data?.message || "Failed to standardize SKUs.");
    } finally {
        skuStandardizing.value = false;
    }
};

// Hero Slides (Super Admin Only)
const heroSlidesList = ref([]);
const heroSlideFilter = ref("all");
const heroSlideModal = ref({
    isOpen: false,
    isEditing: false,
    submitting: false,
    uploadingLeft: false,
    uploadingRight: false,
    uploadingMobile: false,
    form: {
        id: null,
        display_mode: "standard",
        tag: "",
        script_text: "",
        title: "",
        description: "",
        left_image: "",
        mobile_image: "",
        right_image: "",
        button_text: "SHOP THIS BLOUSE",
        button_link: "/shop",
        sort_order: 1,
        is_active: true,
    },
});

const filteredHeroSlides = computed(() => {
    if (heroSlideFilter.value === "active") {
        return heroSlidesList.value.filter((s) => s.is_active);
    }
    return heroSlidesList.value;
});

const fetchHeroSlides = async () => {
    if (!isSuperAdmin.value) return;
    try {
        const response = await axios.get("/api/admin/hero-slides");
        if (response.data && response.data.success) {
            heroSlidesList.value = response.data.data || [];
        }
    } catch (err) {
        console.error("Failed to load hero slides:", err);
    }
};

const openAddHeroSlideModal = () => {
    const nextOrder = heroSlidesList.value.length + 1;
    heroSlideModal.value = {
        isOpen: true,
        isEditing: false,
        submitting: false,
        uploadingLeft: false,
        uploadingRight: false,
        uploadingMobile: false,
        form: {
            id: null,
            display_mode: "standard",
            tag: "",
            script_text: "",
            title: "",
            description: "",
            left_image: "",
            mobile_image: "",
            right_image: "",
            button_text: "SHOP THIS BLOUSE",
            button_link: "/shop",
            sort_order: nextOrder,
            is_active: true,
        },
    };
};

const openEditHeroSlideModal = (slide) => {
    heroSlideModal.value = {
        isOpen: true,
        isEditing: true,
        submitting: false,
        uploadingLeft: false,
        uploadingRight: false,
        uploadingMobile: false,
        form: {
            id: slide.id,
            display_mode: slide.display_mode || "standard",
            tag: slide.tag || "",
            script_text: slide.script_text || "",
            title: slide.title || "",
            description: slide.description || "",
            left_image: slide.left_image || "",
            mobile_image: slide.mobile_image || "",
            right_image: slide.right_image || "",
            button_text: slide.button_text || "SHOP NOW",
            button_link: slide.button_link || "/shop",
            sort_order: slide.sort_order || 1,
            is_active: !!slide.is_active,
        },
    };
};

const handleHeroImageUpload = async (event, side = "left") => {
    const file = event.target.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append("image", file);

    if (side === "left") heroSlideModal.value.uploadingLeft = true;
    else if (side === "mobile") heroSlideModal.value.uploadingMobile = true;
    else heroSlideModal.value.uploadingRight = true;

    try {
        const res = await axios.post("/api/admin/hero-slides/upload-image", formData, {
            headers: { "Content-Type": "multipart/form-data" },
        });
        if (res.data && res.data.url) {
            if (side === "left") {
                heroSlideModal.value.form.left_image = res.data.url;
            } else if (side === "mobile") {
                heroSlideModal.value.form.mobile_image = res.data.url;
            } else {
                heroSlideModal.value.form.right_image = res.data.url;
            }
        }
    } catch (err) {
        console.error("Failed to upload hero banner image:", err);
        alert(err.response?.data?.message || "Failed to upload image.");
    } finally {
        if (side === "left") heroSlideModal.value.uploadingLeft = false;
        else if (side === "mobile") heroSlideModal.value.uploadingMobile = false;
        else heroSlideModal.value.uploadingRight = false;
        event.target.value = "";
    }
};

const submitHeroSlideModal = async () => {
    const isImageOnly = heroSlideModal.value.form.display_mode === 'image_only';
    if ((!isImageOnly && !heroSlideModal.value.form.title.trim()) || !heroSlideModal.value.form.left_image.trim()) {
        alert(isImageOnly ? "Please provide a Banner Image." : "Please provide both a Title and Main Left Card Image.");
        return;
    }

    heroSlideModal.value.submitting = true;
    try {
        if (heroSlideModal.value.isEditing) {
            await axios.put(`/api/admin/hero-slides/${heroSlideModal.value.form.id}`, heroSlideModal.value.form);
        } else {
            await axios.post("/api/admin/hero-slides", heroSlideModal.value.form);
        }
        heroSlideModal.value.isOpen = false;
        await fetchHeroSlides();
    } catch (err) {
        console.error("Failed to save hero slide:", err);
        alert(err.response?.data?.message || "Failed to save hero slide.");
    } finally {
        heroSlideModal.value.submitting = false;
    }
};

const toggleHeroSlideActive = async (slide) => {
    const oldVal = slide.is_active;
    slide.is_active = !oldVal;
    try {
        await axios.put(`/api/admin/hero-slides/${slide.id}`, {
            ...slide,
            is_active: slide.is_active,
        });
    } catch (err) {
        slide.is_active = oldVal;
        console.error("Failed to toggle hero slide active state:", err);
        alert("Failed to update status.");
    }
};

const moveHeroSlide = async (index, direction) => {
    const targetIndex = index + direction;
    if (targetIndex < 0 || targetIndex >= heroSlidesList.value.length) return;

    const list = [...heroSlidesList.value];
    const [moved] = list.splice(index, 1);
    list.splice(targetIndex, 0, moved);

    const reordered = list.map((item, idx) => ({
        id: item.id,
        sort_order: idx + 1,
    }));

    heroSlidesList.value = list.map((item, idx) => ({
        ...item,
        sort_order: idx + 1,
    }));

    try {
        await axios.post("/api/admin/hero-slides/reorder", {
            slides: reordered,
        });
    } catch (err) {
        console.error("Failed to reorder hero slides:", err);
    }
};

const deleteHeroSlide = async (slide) => {
    if (!confirm(`Are you sure you want to delete this hero slide?`)) return;

    try {
        await axios.delete(`/api/admin/hero-slides/${slide.id}`);
        await fetchHeroSlides();
    } catch (err) {
        console.error("Failed to delete hero slide:", err);
        alert("Failed to delete hero slide.");
    }
};

// ==========================================
// 👑 Our Story & Founder Image (Super Admin Only)
// ==========================================
const storyAdminImage = ref('/asset/mother.jpg');
const storyAdminDefault = ref('/asset/mother.jpg');
const storyAdminFit = ref('contain');
const storyAdminPosition = ref('top center');
const storyAdminMode = ref('file'); // 'file' | 'url'
const storyAdminFile = ref(null);
const storyAdminUrlInput = ref('');
const storyAdminPreview = ref('');
const storyAdminFileInput = ref(null);
const storyAdminUploading = ref(false);
const storyAdminSaving = ref(false);
const storyAdminMsg = ref('');
const storyAdminError = ref('');

const fetchStoryAdminSetting = async () => {
    if (!isSuperAdmin.value) return;
    try {
        const res = await axios.get('/api/admin/story-image');
        if (res.data?.success && res.data.data) {
            storyAdminImage.value = res.data.data.story_image || '/asset/mother.jpg';
            storyAdminPreview.value = res.data.data.story_image || '/asset/mother.jpg';
            storyAdminFit.value = res.data.data.story_image_fit || 'contain';
            storyAdminPosition.value = res.data.data.story_image_position || 'top center';
            if (res.data.data.is_custom) {
                storyAdminUrlInput.value = res.data.data.story_image;
            }
        }
    } catch (err) {
        console.error('Failed to load story admin setting:', err);
    }
};

const setStoryFit = (fit, position) => {
    storyAdminFit.value = fit;
    storyAdminPosition.value = position;
};

const triggerStoryAdminFileInput = () => {
    if (storyAdminFileInput.value) {
        storyAdminFileInput.value.click();
    }
};

const handleStoryAdminFileSelect = (e) => {
    const file = e.target?.files?.[0];
    if (!file) return;
    if (!file.type.startsWith('image/')) {
        storyAdminError.value = 'Please select a valid image file (JPG, PNG, WEBP).';
        return;
    }
    if (file.size > 10 * 1024 * 1024) {
        storyAdminError.value = 'Image size exceeds 10MB limit.';
        return;
    }
    storyAdminError.value = '';
    storyAdminFile.value = file;
    storyAdminPreview.value = URL.createObjectURL(file);
};

const handleStoryAdminFileDrop = (e) => {
    const file = e.dataTransfer?.files?.[0];
    if (!file) return;
    if (!file.type.startsWith('image/')) {
        storyAdminError.value = 'Please drop a valid image file (JPG, PNG, WEBP).';
        return;
    }
    if (file.size > 10 * 1024 * 1024) {
        storyAdminError.value = 'Image size exceeds 10MB limit.';
        return;
    }
    storyAdminError.value = '';
    storyAdminFile.value = file;
    storyAdminPreview.value = URL.createObjectURL(file);
};

const onStoryAdminUrlInput = () => {
    storyAdminError.value = '';
    storyAdminPreview.value = storyAdminUrlInput.value.trim() || storyAdminImage.value || '/asset/mother.jpg';
};

const saveStoryAdminImage = async () => {
    if (!isSuperAdmin.value) return;
    storyAdminSaving.value = true;
    storyAdminError.value = '';
    storyAdminMsg.value = '';

    try {
        if (storyAdminMode.value === 'file' && storyAdminFile.value) {
            const formData = new FormData();
            formData.append('image', storyAdminFile.value);
            formData.append('fit', storyAdminFit.value);
            formData.append('position', storyAdminPosition.value);
            const res = await axios.post('/api/admin/story-image/upload', formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            if (res.data?.success && res.data.data?.story_image) {
                storyAdminImage.value = res.data.data.story_image;
                storyAdminPreview.value = res.data.data.story_image;
                storyAdminFit.value = res.data.data.story_image_fit || storyAdminFit.value;
                storyAdminPosition.value = res.data.data.story_image_position || storyAdminPosition.value;
                storyAdminFile.value = null;
                storyAdminMsg.value = '✓ Storefront Our Story image and fit settings updated successfully!';
                setTimeout(() => { storyAdminMsg.value = ''; }, 4000);
            }
        } else {
            const imageUrl = storyAdminUrlInput.value.trim() || storyAdminImage.value;
            const res = await axios.post('/api/admin/story-image/update', {
                image_url: imageUrl,
                fit: storyAdminFit.value,
                position: storyAdminPosition.value,
            });
            if (res.data?.success && res.data.data?.story_image) {
                storyAdminImage.value = res.data.data.story_image;
                storyAdminPreview.value = res.data.data.story_image;
                storyAdminFit.value = res.data.data.story_image_fit || storyAdminFit.value;
                storyAdminPosition.value = res.data.data.story_image_position || storyAdminPosition.value;
                storyAdminMsg.value = '✓ Storefront Our Story image and fit settings updated successfully!';
                setTimeout(() => { storyAdminMsg.value = ''; }, 4000);
            }
        }
    } catch (err) {
        console.error('Failed to save story image in admin:', err);
        storyAdminError.value = err.response?.data?.message || 'Failed to update story image.';
    } finally {
        storyAdminSaving.value = false;
    }
};

const resetStoryAdminToDefault = async () => {
    if (!isSuperAdmin.value) return;
    if (!confirm('Are you sure you want to reset the Our Story image back to the original default photo (/asset/mother.jpg)?')) return;

    storyAdminSaving.value = true;
    storyAdminError.value = '';
    storyAdminMsg.value = '';

    try {
        const res = await axios.post('/api/admin/story-image/update', { reset: true });
        if (res.data?.success) {
            storyAdminImage.value = res.data.data?.story_image || '/asset/mother.jpg';
            storyAdminPreview.value = storyAdminImage.value;
            storyAdminFit.value = res.data.data?.story_image_fit || 'contain';
            storyAdminPosition.value = res.data.data?.story_image_position || 'top center';
            storyAdminUrlInput.value = '';
            storyAdminFile.value = null;
            storyAdminMsg.value = '✓ Reset to original default image!';
            setTimeout(() => { storyAdminMsg.value = ''; }, 4000);
        }
    } catch (err) {
        console.error('Failed to reset story image in admin:', err);
        storyAdminError.value = err.response?.data?.message || 'Failed to reset story image.';
    } finally {
        storyAdminSaving.value = false;
    }
};

// ==========================================
// 🎉 Festival Mode Admin Logic
// ==========================================
const festivalForm = ref({
    is_enabled: false,
    festival_key: 'diwali',
    festival_name: 'Diwali Grand Celebration',
    hero_section_enabled: true,
    hero_desktop_image: '',
    hero_mobile_image: '',
    hero_overlay_opacity: 0.2,
    ornaments_enabled: true,
    ornament_type: 'diyas_toran',
    splash_enabled: true,
    splash_greeting: 'Wishing You a Joyous Festive Season',
    splash_style: 'maroon_gold',
    header_badge_text: 'FESTIVAL & WEDDING SPECIAL',
    section_headers_enabled: true,
    section_header_tag: 'FRESH OFF THE RUNWAY • FESTIVE EDIT',
    section_header_motif: 'diya',
    product_badges_enabled: true,
    product_badge_icon: '✨',
    product_badge_style: 'maroon_gold',
    product_badge_prefix: '',
    festival_icon: 'diya',
    hero_offer_text: 'Diwali Offer ✨',
    floating_bar_text: 'REVEAL YOUR DIWALI GIFT',
    floating_bar_mobile_text: 'Diwali Gift ✨',
    revealed_festive_tag: '✦ DIWALI FESTIVE GIFT UNLOCKED ✦',
    voucher_badge_text: 'DIWALI SPECIAL',
});

const festivalIconList = [
    { key: 'diya', label: 'Diya / Deepam', emoji: '🪔', desc: 'Diwali & Traditional' },
    { key: 'lantern', label: 'Moroccan Lantern', emoji: '🏮', desc: 'Ramadan & Eid' },
    { key: 'pongal_pot', label: 'Pongal Pot / Kalash', emoji: '🌾', desc: 'Pongal & Sankranti' },
    { key: 'crescent', label: 'Crescent Moon & Star', emoji: '🌙', desc: 'Eid & Royal Heritage' },
    { key: 'sparkle', label: 'Golden Sparkles', emoji: '✨', desc: 'Navratri & Auspicious' },
    { key: 'gift', label: 'Luxury Gift Box', emoji: '🎁', desc: 'Gifting & New Year' },
    { key: 'lotus', label: 'Sacred Lotus', emoji: '🪷', desc: 'Durga Puja & Lakshmi' },
    { key: 'firecracker', label: 'Firecracker / Sparkler', emoji: '🎆', desc: 'Grand Celebration' },
    { key: 'tree', label: 'Festive Tree', emoji: '🎄', desc: 'Christmas & Holiday' },
    { key: 'crown', label: 'Royal Crown', emoji: '👑', desc: 'Heritage Luxury' },
    { key: 'custom', label: 'Custom Symbol', emoji: '✏️', desc: 'Any Emoji / Text' }
];

const applyFestivalCampaignPreset = (presetKey) => {
    switch (presetKey) {
        case 'diwali':
            festivalForm.value.festival_key = 'diwali';
            festivalForm.value.festival_name = 'Diwali';
            festivalForm.value.festival_icon = 'diya';
            festivalForm.value.ornament_type = 'diyas_toran';
            festivalForm.value.section_header_motif = 'diya';
            festivalForm.value.product_badge_icon = '🪔';
            festivalForm.value.splash_greeting = 'Wishing You a Joyous & Prosperous Diwali';
            festivalForm.value.header_badge_text = 'DIWALI FESTIVE SPECIAL';
            festivalForm.value.hero_offer_text = 'Diwali Offer ✨';
            festivalForm.value.floating_bar_text = 'REVEAL YOUR DIWALI GIFT';
            festivalForm.value.floating_bar_mobile_text = 'Diwali Gift ✨';
            festivalForm.value.revealed_festive_tag = '✦ DIWALI FESTIVE GIFT UNLOCKED ✦';
            festivalForm.value.voucher_badge_text = 'DIWALI SPECIAL';
            if (settings.value?.welcome_gift) {
                settings.value.welcome_gift.title = 'A Little Diwali Magic';
            }
            break;
        case 'pongal':
            festivalForm.value.festival_key = 'pongal';
            festivalForm.value.festival_name = 'Pongal';
            festivalForm.value.festival_icon = 'pongal_pot';
            festivalForm.value.ornament_type = 'diyas_toran';
            festivalForm.value.section_header_motif = 'sparkle';
            festivalForm.value.product_badge_icon = '🌾';
            festivalForm.value.splash_greeting = 'Happy Pongal & Makar Sankranti';
            festivalForm.value.header_badge_text = 'PONGAL HARVEST SPECIAL';
            festivalForm.value.hero_offer_text = 'Pongal Offer ✨';
            festivalForm.value.floating_bar_text = 'REVEAL YOUR PONGAL GIFT';
            festivalForm.value.floating_bar_mobile_text = 'Pongal Gift ✨';
            festivalForm.value.revealed_festive_tag = '✦ PONGAL FESTIVE GIFT UNLOCKED ✦';
            festivalForm.value.voucher_badge_text = 'PONGAL SPECIAL';
            if (settings.value?.welcome_gift) {
                settings.value.welcome_gift.title = 'A Little Pongal Magic';
            }
            break;
        case 'eid':
            festivalForm.value.festival_key = 'eid';
            festivalForm.value.festival_name = 'Eid';
            festivalForm.value.festival_icon = 'crescent';
            festivalForm.value.ornament_type = 'lanterns';
            festivalForm.value.section_header_motif = 'sparkle';
            festivalForm.value.product_badge_icon = '🌙';
            festivalForm.value.splash_greeting = 'Eid Mubarak & Blessed Celebrations';
            festivalForm.value.header_badge_text = 'EID ROYAL CELEBRATION';
            festivalForm.value.hero_offer_text = 'Eid Mubarak Offer ✨';
            festivalForm.value.floating_bar_text = 'REVEAL YOUR EID GIFT';
            festivalForm.value.floating_bar_mobile_text = 'Eid Gift ✨';
            festivalForm.value.revealed_festive_tag = '✦ EID FESTIVE GIFT UNLOCKED ✦';
            festivalForm.value.voucher_badge_text = 'EID SPECIAL';
            if (settings.value?.welcome_gift) {
                settings.value.welcome_gift.title = 'A Little Eid Magic';
            }
            break;
        case 'navratri':
            festivalForm.value.festival_key = 'navratri';
            festivalForm.value.festival_name = 'Navratri';
            festivalForm.value.festival_icon = 'sparkle';
            festivalForm.value.ornament_type = 'diyas_toran';
            festivalForm.value.section_header_motif = 'sparkle';
            festivalForm.value.product_badge_icon = '✨';
            festivalForm.value.splash_greeting = 'Happy Navratri & Joyous Festive Celebrations';
            festivalForm.value.header_badge_text = 'NAVRATRI UTSAV SPECIAL';
            festivalForm.value.hero_offer_text = 'Navratri Offer ✨';
            festivalForm.value.floating_bar_text = 'REVEAL YOUR NAVRATRI GIFT';
            festivalForm.value.floating_bar_mobile_text = 'Navratri Gift ✨';
            festivalForm.value.revealed_festive_tag = '✦ NAVRATRI FESTIVE GIFT UNLOCKED ✦';
            festivalForm.value.voucher_badge_text = 'NAVRATRI SPECIAL';
            if (settings.value?.welcome_gift) {
                settings.value.welcome_gift.title = 'A Little Navratri Magic';
            }
            break;
        case 'newyear':
            festivalForm.value.festival_key = 'newyear';
            festivalForm.value.festival_name = 'New Year';
            festivalForm.value.festival_icon = 'gift';
            festivalForm.value.ornament_type = 'stars';
            festivalForm.value.section_header_motif = 'sparkle';
            festivalForm.value.product_badge_icon = '🎁';
            festivalForm.value.splash_greeting = 'Merry Christmas & Happy New Year';
            festivalForm.value.header_badge_text = 'HOLIDAY & NEW YEAR SPECIAL';
            festivalForm.value.hero_offer_text = 'Holiday Offer ✨';
            festivalForm.value.floating_bar_text = 'REVEAL YOUR HOLIDAY GIFT';
            festivalForm.value.floating_bar_mobile_text = 'Holiday Gift ✨';
            festivalForm.value.revealed_festive_tag = '✦ HOLIDAY FESTIVE GIFT UNLOCKED ✦';
            festivalForm.value.voucher_badge_text = 'NEW YEAR SPECIAL';
            if (settings.value?.welcome_gift) {
                settings.value.welcome_gift.title = 'A Little Holiday Magic';
            }
            break;
    }
};

const autoFillFromFestivalName = () => {
    const raw = (festivalForm.value.festival_name || '').trim();
    if (!raw) return;
    const upper = raw.toUpperCase();
    festivalForm.value.hero_offer_text = `${raw} Offer ✨`;
    festivalForm.value.floating_bar_text = `REVEAL YOUR ${upper} GIFT`;
    festivalForm.value.floating_bar_mobile_text = `${raw} Gift ✨`;
    festivalForm.value.revealed_festive_tag = `✦ ${upper} FESTIVE GIFT UNLOCKED ✦`;
    festivalForm.value.voucher_badge_text = `${upper} SPECIAL`;
    if (settings.value?.welcome_gift) {
        settings.value.welcome_gift.title = `A Little ${raw} Magic`;
    }
};

const getSplashGreetingPreviewStyle = computed(() => {
    switch (festivalForm.value.splash_style) {
        case 'gold_amber':
            return {
                background: 'linear-gradient(135deg, rgba(254, 243, 199, 0.95) 0%, rgba(253, 230, 138, 0.98) 100%)',
                color: '#6E1F3A',
                border: '1.2px solid rgba(212, 175, 55, 0.8)',
                boxShadow: '0 8px 22px rgba(212, 175, 55, 0.3)',
            };
        case 'emerald_gold':
            return {
                background: 'linear-gradient(135deg, rgba(6, 95, 70, 0.95) 0%, rgba(6, 78, 59, 0.98) 100%)',
                color: '#F7E7A9',
                border: '1.2px solid rgba(212, 175, 55, 0.85)',
                boxShadow: '0 8px 24px rgba(6, 95, 70, 0.35)',
            };
        case 'maroon_gold':
        default:
            return {
                background: 'linear-gradient(135deg, rgba(110, 31, 58, 0.95) 0%, rgba(74, 18, 36, 0.98) 100%)',
                color: '#F7E7A9',
                border: '1.2px solid rgba(212, 175, 55, 0.85)',
                boxShadow: '0 8px 24px rgba(110, 31, 58, 0.35)',
            };
    }
});

const adminSplashTestVisible = ref(false);
const runAdminSplashTest = () => {
    // Sync current settings locally so test renders live form changes
    festivalStore.updateConfigLocally(festivalForm.value);
    adminSplashTestVisible.value = true;
    setTimeout(() => {
        adminSplashTestVisible.value = false;
    }, 4200);
};

const getFestivalBadgePreviewStyle = computed(() => {
    switch (festivalForm.value.product_badge_style) {
        case 'gold_maroon':
            return {
                background: 'linear-gradient(135deg, #D4AF37 0%, #B8860B 100%)',
                color: '#4A1224',
                border: '1px solid #FFE58F',
                boxShadow: '0 4px 10px rgba(212, 175, 55, 0.35)',
            };
        case 'emerald_gold':
            return {
                background: 'linear-gradient(135deg, #065F46 0%, #064E3B 100%)',
                color: '#F7E7A9',
                border: '1px solid #34D399',
                boxShadow: '0 4px 10px rgba(6, 95, 70, 0.35)',
            };
        case 'crimson_gold':
            return {
                background: 'linear-gradient(135deg, #9F1239 0%, #4C0519 100%)',
                color: '#FEE2E2',
                border: '1px solid #F43F5E',
                boxShadow: '0 4px 10px rgba(159, 18, 57, 0.35)',
            };
        case 'maroon_gold':
        default:
            return {
                background: 'linear-gradient(135deg, #6E1F3A 0%, #4A1224 100%)',
                color: '#F7E7A9',
                border: '1px solid #D4AF37',
                boxShadow: '0 4px 10px rgba(110, 31, 58, 0.35)',
            };
    }
});

const desktopBannerFile = ref(null);
const mobileBannerFile = ref(null);
const desktopFileInputRef = ref(null);
const mobileFileInputRef = ref(null);

const festivalAdminLoading = ref(false);
const festivalAdminSaving = ref(false);
const festivalAdminMsg = ref('');
const festivalAdminError = ref('');

const fetchFestivalSettings = async () => {
    try {
        festivalAdminLoading.value = true;
        const res = await axios.get('/api/admin/festival-mode');
        if (res.data?.success && res.data.data) {
            festivalForm.value = { ...festivalForm.value, ...res.data.data };
        }
    } catch (err) {
        console.warn('Could not fetch festival mode settings for admin:', err);
    } finally {
        festivalAdminLoading.value = false;
    }
};

const handleDesktopFileSelect = (e) => {
    const file = e.target.files?.[0];
    if (file) {
        desktopBannerFile.value = file;
        const reader = new FileReader();
        reader.onload = (ev) => {
            festivalForm.value.hero_desktop_image = ev.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const handleMobileFileSelect = (e) => {
    const file = e.target.files?.[0];
    if (file) {
        mobileBannerFile.value = file;
        const reader = new FileReader();
        reader.onload = (ev) => {
            festivalForm.value.hero_mobile_image = ev.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const uploadFestivalBanner = async (type) => {
    const file = type === 'mobile' ? mobileBannerFile.value : desktopBannerFile.value;
    if (!file) return;

    festivalAdminSaving.value = true;
    festivalAdminError.value = '';
    try {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('type', type);

        const res = await axios.post('/api/admin/festival-mode/upload-hero', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });

        if (res.data?.success && res.data.url) {
            if (type === 'mobile') {
                festivalForm.value.hero_mobile_image = res.data.url;
                mobileBannerFile.value = null;
            } else {
                festivalForm.value.hero_desktop_image = res.data.url;
                desktopBannerFile.value = null;
            }
            festivalAdminMsg.value = `✓ ${type === 'mobile' ? 'Mobile' : 'Desktop'} banner uploaded successfully!`;
            setTimeout(() => { festivalAdminMsg.value = ''; }, 4000);
        }
    } catch (err) {
        console.error('Failed to upload festival banner:', err);
        festivalAdminError.value = err.response?.data?.message || 'Banner upload failed.';
    } finally {
        festivalAdminSaving.value = false;
    }
};

const resetBanner = (type) => {
    if (type === 'mobile') {
        festivalForm.value.hero_mobile_image = '';
        mobileBannerFile.value = null;
    } else {
        festivalForm.value.hero_desktop_image = '';
        desktopBannerFile.value = null;
    }
};

const saveFestivalSettings = async () => {
    festivalAdminSaving.value = true;
    festivalAdminError.value = '';
    festivalAdminMsg.value = '';
    try {
        if (desktopBannerFile.value) {
            await uploadFestivalBanner('desktop');
        }
        if (mobileBannerFile.value) {
            await uploadFestivalBanner('mobile');
        }

        const res = await axios.post('/api/admin/festival-mode', festivalForm.value);
        if (res.data?.success) {
            festivalStore.updateConfigLocally(festivalForm.value);
            festivalAdminMsg.value = '✓ Festival Mode settings saved successfully!';
            setTimeout(() => { festivalAdminMsg.value = ''; }, 4000);
        }
    } catch (err) {
        console.error('Failed to save festival mode settings:', err);
        festivalAdminError.value = err.response?.data?.message || 'Failed to save festival settings.';
    } finally {
        festivalAdminSaving.value = false;
    }
};

onMounted(() => {
    fetchSettings();
    fetchAdminBranches();
    fetchAnnouncementsList();
    fetchSectionBadgesList();
    fetchOccasionsList();
    fetchCoupons();
    fetchHeroSlides();
    fetchStoryAdminSetting();
    fetchFestivalSettings();
});
</script>
