/**
 * Shows the version of the running MuckiSafe Docker image (fallback: plugin version) below the
 * project name and hides the Core and Master version lines. The original sw-version component stays untouched.
 */
import template from './sw-version.html.twig';

const API_PATH = '_action/muckisafe/container-version';

Shopware.Component.override('sw-version', {
    template,

    data() {
        return {
            muckiSafeContainerVersion: null,
        };
    },

    created() {
        this.loadMuckiSafeContainerVersion();
    },

    methods: {
        async loadMuckiSafeContainerVersion() {
            const httpClient = Shopware.Application.getContainer('init').httpClient;

            try {
                const response = await httpClient.get(API_PATH, {
                    headers: {
                        Accept: 'application/json',
                        Authorization: `Bearer ${Shopware.Context.api.authToken.access}`,
                    },
                });
                this.muckiSafeContainerVersion = response.data?.version ?? null;
            } catch {
                this.muckiSafeContainerVersion = null;
            }
        },
    },
});
