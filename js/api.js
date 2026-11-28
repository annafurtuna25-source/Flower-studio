const API_URL = "/Flower-studio/backend";

async function apiRequest(endpoint, options = {}) {
    const response = await fetch(
        `${API_URL}${endpoint}`,
        {
            ...options,
            headers: {
                "Accept": "application/json",
                ...(options.body
                    ? { "Content-Type": "application/json" }
                    : {}),
                ...options.headers
            }
        }
    );

    const result = await response.json();

    if (!response.ok) {
        throw new Error(
            result.error?.message ||
            "A aparut o eroare la server."
        );
    }

    return result;
}

const FlowerAPI = {

    // Produse
    getProduse(params = {}) {
        const query = new URLSearchParams(params);
        return apiRequest(`/produse?${query}`);
    },

    getProdus(id) {
        return apiRequest(`/produse/${id}`);
    },

    // Categorii
    getCategorii() {
        return apiRequest("/categorii");
    },

    getProduseCategorie(id) {
        return apiRequest(`/categorii/${id}/produse`);
    },

    // Flori individuale
    getFlori() {
        return apiRequest("/flori");
    },

    // Ambalaje
    getAmbalaje() {
        return apiRequest("/ambalaje");
    },

    // Panglici
    getPanglici() {
        return apiRequest("/panglici");
    },

    // Accesorii
    getAccesorii() {
        return apiRequest("/accesorii");
    },

    // Promotii
    getPromotii() {
        return apiRequest("/promotii");
    },

    // Verificarea serverului
    health() {
        return apiRequest("/health");
    }
};