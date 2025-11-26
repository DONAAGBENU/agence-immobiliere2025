<div class="mb-4">
    <label class="block text-gray-700">Type de bien</label>
    <select name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        <option value="maison">Maison</option>
        <option value="appartement">Appartement</option>
        <option value="terrain">Terrain</option>
        <option value="villa">Villa</option>
        <option value="bureau">Bureau</option>
    </select>
</div>

<div class="mb-4">
    <label class="block text-gray-700">Transaction</label>
    <select name="transaction" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        <option value="vente">À vendre</option>
        <option value="location">À louer</option>
    </select>
</div>

<div class="mb-4">
    <label class="block text-gray-700">Nombre de chambres</label>
    <input type="number" name="chambres" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>

<div class="mb-4">
    <label class="block text-gray-700">Nombre d'étages</label>
    <input type="number" name="etages" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>

<div class="mb-4">
    <label class="block text-gray-700">Surface (m²)</label>
    <input type="number" name="surface" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>

<div class="mb-4">
    <label class="block text-gray-700">Modes de paiement (séparés par des virgules)</label>
    <input type="text" name="paiement" placeholder="cash, crédit, leasing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>

<div class="mb-4">
    <label class="block text-gray-700">Image URL</label>
    <input type="text" name="image" placeholder="https://..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
</div>