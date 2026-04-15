import { FinancialDocumentImportFormSchemaType } from '@nodifi/ui';
import { FieldPath } from 'react-hook-form';

/**
 * Recursively traverses the form data to find the path to the value with
 * the given ID. We do this so we can set the mapped scorecard category
 * of the value in the form regardless of how many layers deep it is.
 */
export const findScorecardPathForValue = (
  years: FinancialDocumentImportFormSchemaType['years'],
  id: string
): FieldPath<FinancialDocumentImportFormSchemaType> | false => {
  const findValuePath = (
    values: App.Calculators.FinancialScorecards.Data.Responses.ImportFinancialScorecardValueData[],
    id: string,
    prefix: string
  ) =>
    values.reduce((acc, curr, index) => {
      return curr.id === id ? `${prefix}${index}` : acc;
    }, '');

  const findCategoryPath = (
    categories: App.Calculators.FinancialScorecards.Data.Responses.ImportFinancialScorecardCategoryData[],
    id: string,
    prefix: string
  ): string =>
    categories.reduce((acc, curr, index) => {
      const path =
        findValuePath(curr.values, id, `${prefix}${index}.values.`) ||
        findCategoryPath(curr?.categories ?? [], id, `${prefix}${index}.categories.`);

      return path ? path : acc;
    }, '');

  const findYearPath = (
    years: App.Calculators.FinancialScorecards.Data.Responses.ImportFinancialScorecardYearData[],
    id: string
  ): string =>
    years.reduce((acc, curr, index) => findCategoryPath(curr.categories, id, `years.${index}.categories.`) || acc, '');

  const path = findYearPath(years, id);

  return path ? (`${path}.scorecardCategories` as FieldPath<FinancialDocumentImportFormSchemaType>) : false;
};
