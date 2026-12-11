// --- ALGORITMA SAW & PENCARIAN ---
function getProcessedData() {
    if (products.length === 0) {
        return {
            list: [],
            stats: { total: 0, kritis: 0, peringatan: 0, aman: 0 }
        };
    }

    const minStock = Math.min(...products.map(p => p.currentStock)) || 1;
    const maxSpeed = 5;
    const maxLife = 5;
    const minPrice = Math.min(...products.map(p => p.price)) || 1;

    const wStock = weights.stock / 100;
    const wSpeed = weights.speed / 100;
    const wLife = weights.life / 100;
    const wPrice = weights.price / 100;

    let list = products.map(p => {
        const valSpeed = salesSpeedMap[p.salesSpeed] || 3;
        const valLife = shelfLifeMap[p.shelfLife] || 3;
        const nStock = minStock / (p.currentStock || 1);
        const nSpeed = valSpeed / maxSpeed;
        const nLife = valLife / maxLife;
        const nPrice = minPrice / (p.price || 1);
        const score = (nStock * wStock) + (nSpeed * wSpeed) + (nLife * wLife) + (nPrice * wPrice);

        let status = 'Aman';
        let color = 'text-[#0D9488] bg-[#0D9488]/10 border-[#0D9488]/30';
        if (score > 0.7) {
            status = 'Kritis';
            color = 'text-[#EF4444] bg-[#EF4444]/10 border-[#EF4444]/30';
        } else if (score > 0.5) {
            status = 'Peringatan';
            color = 'text-[#D97706] bg-[#F59E0B]/10 border-[#F59E0B]/30';
        }
        return { ...p, score, status, color };
    })
    .sort((a, b) => b.score - a.score)
    .map((p, index) => ({ ...p, globalRank: index + 1 }));

    const stats = {
        total: products.length,
        kritis: list.filter(p => p.status === 'Kritis').length,
        peringatan: list.filter(p => p.status === 'Peringatan').length,
        aman: list.filter(p => p.status === 'Aman').length
    };

    const filteredList = list.filter(p =>
        p.name.toLowerCase().includes(searchTerm) ||
        p.category.toLowerCase().includes(searchTerm)
    );

    return { list: filteredList, stats };
}
