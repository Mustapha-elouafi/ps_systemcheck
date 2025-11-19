<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="border-b border-gray-200 bg-gradient-to-r from-ps-blue to-blue-500 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">System Check</h2>
            <p class="text-blue-100 text-sm mt-1">Monitor your PrestaShop environment health</p>
        </div>

        <div class="p-6">
            {* Tab Navigation *}
            <div class="border-b border-gray-200 mb-6">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <button type="button" class="tab-button tab-button-active" data-tab="php"
                        onclick="switchTab('php')">
                        <svg class="inline-block w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        PHP Info
                    </button>
                    <button type="button" class="tab-button" data-tab="extensions" onclick="switchTab('extensions')">
                        <svg class="inline-block w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Extensions
                    </button>
                    <button type="button" class="tab-button" data-tab="directories" onclick="switchTab('directories')">
                        <svg class="inline-block w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        Directories permissions
                    </button>
                    <button type="button" class="tab-button" data-tab="ps" onclick="switchTab('ps')">
                        <svg class="inline-block w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        PrestaShop
                    </button>
                </nav>
            </div>

            {* Tab Content *}
            <div id="tab-content">
                {* PHP Info Tab *}
                <div id="php-tab" class="tab-pane active">
                    {include file='module:ps_systemcheck/views/templates/admin/table.tpl' data=$php_info->getVersions() title="PHP Version Info"}
                </div>

                {* Extensions Tab *}
                <div id="extensions-tab" class="tab-pane hidden">
                    {include file='module:ps_systemcheck/views/templates/admin/table.tpl' data=$php_info->getPhpExtensions() title="PHP Extensions"}
                </div>

                {* Directories Tab *}
                <div id="directories-tab" class="tab-pane hidden">
                    {include file='module:ps_systemcheck/views/templates/admin/table.tpl' data=$php_info->getDirectories() title="Directories Writable Status"}
                </div>

                {* PrestaShop Checks Tab *}
                <div id="ps-tab" class="tab-pane hidden">
                    {include file='module:ps_systemcheck/views/templates/admin/table.tpl' data=$ps_requirements title="PrestaShop Requirements"}
                </div>
            </div>
        </div>
    </div>
</div>

{* Tab Switching Script *}
<script>
    function switchTab(tabName) {
        // Hide all tab panes
        document.querySelectorAll('.tab-pane').forEach(pane => {
            pane.classList.add('hidden');
            pane.classList.remove('active');
        });

        // Remove active class from all buttons
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('tab-button-active');
        });

        // Show selected tab pane
        const selectedPane = document.getElementById(tabName + '-tab');
        if (selectedPane) {
            selectedPane.classList.remove('hidden');
            selectedPane.classList.add('active');
        }

        // Add active class to clicked button
        const selectedBtn = document.querySelector('[data-tab="' + tabName + '"]');
        if (selectedBtn) {
            selectedBtn.classList.add('tab-button-active');
        }
    }
</script>