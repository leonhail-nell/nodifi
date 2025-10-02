import { AssetParent, AssetsConfiguration } from '@/Constants';
import { type KeyOfAssetParent } from '@/Types';

interface ParseAssetsData {
  id: number;
  title: string;
  value: number;
  financed: number;
  owing: number;
  items: (App.Data.Applications.AssetData | App.Data.Applications.LiabilityData | App.Data.Applications.ExpenseData)[];
}

/**
 * Parses and aggregates a given person's financial data based on assets, liabilities, and expenses.
 *
 * The function works as follows:
 * 1. Combines the assets, liabilities, and expenses of the provided person into one array.
 * 2. Maps over the keys of `AssetParent` to filter and categorize these combined items based on the configuration.
 * 3. Returns an array of objects containing:
 *    - `id`: An index of the parent asset.
 *    - `title`: The title of the parent asset.
 *    - `value`: Total value of the items falling under the parent asset. It sums up either `value` from assets or `amount` from expenses.
 *    - `financed`: Total financed amount of the items under the parent asset.
 *    - `owing`: Total amount owing for the items under the parent asset.
 *    - `items`: The items that fall under this parent asset.
 *
 * @param {Person} person - The person object containing their assets, liabilities, and expenses data.
 * @returns {ParseAssetsData[]} An array of aggregated financial data based on assets, liabilities, and expenses for the given person.
 */
export const parseAssetsData = (
  data?:
    | (App.Data.Applications.PersonData & {
        assets: App.Data.Applications.AssetData[];
        liabilities: App.Data.Applications.LiabilityData[];
        expenses: App.Data.Applications.ExpenseData[];
      })
    | (App.Data.Applications.ApplicationData & {
        assets: App.Data.Applications.AssetData[];
        liabilities: App.Data.Applications.LiabilityData[];
        expenses: App.Data.Applications.ExpenseData[];
      })
): ParseAssetsData[] | [] => {
  if (!data) return [];

  const combinedItems = [...data.assets, ...data.liabilities, ...data.expenses];

  return Object.keys(AssetParent).map((parent, index) => {
    const parentItems = combinedItems?.filter(
      (item) =>
        item.kind &&
        Object.keys(AssetsConfiguration[AssetParent[parent as KeyOfAssetParent]]?.details || []).includes(item.kind.id)
    );

    return {
      id: index,
      title: AssetParent[parent as KeyOfAssetParent],
      value: parentItems?.reduce(
        (acc, curr) =>
          acc +
          parseFloat(
            (curr as App.Data.Applications.AssetData).value?.value ||
              (curr as App.Data.Applications.ExpenseData).amount?.value ||
              '0'
          ),
        0
      ),
      // Requirement: only set creditLimit for Cards rows
      financed: parentItems?.reduce(
        (acc, curr) =>
          acc +
          parseFloat(
            parent === 'Cards'
              ? (curr as App.Data.Applications.LiabilityData).creditLimit?.value || '0'
              : curr.amountFinanced?.value || '0'
          ),
        0
      ),
      owing: parentItems?.reduce((acc, curr) => acc + parseFloat(curr.amountOwing?.value || '0'), 0),
      items: parentItems,
    };
  });
};
