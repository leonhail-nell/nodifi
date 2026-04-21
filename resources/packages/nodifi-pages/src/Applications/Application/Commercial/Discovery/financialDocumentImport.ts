import { CalculatorsEnumsCalculatorType, CalculatorsFinancialScorecardsEnumsPeriodType } from '@nodifi/types';
import {
  BaseCalculatorInput,
  FinancialDocumentImportFormSchemaType,
  FinancialScorecardCalculatorSchemaType,
  FinancialScorecardFormSchemaType,
  NumberOfPeriodsOptions,
} from '@nodifi/ui';
import { transformPeriodResponseData } from '@nodifi/utils';
import { getYear } from 'date-fns';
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

  return path ? (`${path}.scorecardCategory` as FieldPath<FinancialDocumentImportFormSchemaType>) : false;
};

export const addScorecardToInput = (
  scorecard: App.Calculators.FinancialScorecards.Data.Scorecard,
  calculator: App.Calculators.Data.CalculatorData & {
    input: BaseCalculatorInput & App.Calculators.FinancialScorecards.Data.Scorecard;
  }
): FinancialScorecardFormSchemaType => {
  return {
    selectedBusiness:
      calculator.parties?.at(0) ??
      (calculator.isAggregable
        ? { id: '', kind: { id: '', name: '' }, name: 'Consolidated Group', hasAssetsOrLiabilities: false }
        : undefined),
    businessId: calculator.parties?.at(0)?.id || calculator.id || '',
    businessName: calculator.parties?.at(0)?.name || '',
    collectedIncomeExpenseAdjustments:
      scorecard.collectedIncomeExpenseAdjustments.map((adjustment) => ({
        ...adjustment,
        periods: adjustment.periods.map((period) => ({
          year: period.year,
          amount: period.amount.value,
        })),
      })) ?? [],
    numberOfPeriods: scorecard.numberOfPeriods || NumberOfPeriodsOptions[0],
    periodType: scorecard.periodType || CalculatorsFinancialScorecardsEnumsPeriodType.Financial,
    periods: scorecard.periods.map((period) => transformPeriodResponseData(period)) || [],
    collectedPeriods: Object.values(scorecard.collectedPeriods ?? []).reduce(
      (acc, period) => ({ ...acc, [period.year]: transformPeriodResponseData(period) }),
      {}
    ),
    description: scorecard.description,
    toYear: scorecard.toYear || getYear(new Date()).toString(),
  };
};

export const addScorecardToCalculator = (
  scorecard: App.Calculators.FinancialScorecards.Data.Scorecard,
  calculator: App.Calculators.Data.CalculatorData & {
    input: BaseCalculatorInput & App.Calculators.FinancialScorecards.Data.Scorecard;
  }
): FinancialScorecardCalculatorSchemaType => {
  return {
    type: CalculatorsEnumsCalculatorType.FinancialScorecard,
    parties: calculator.parties || [],
    aggregationMethod: calculator.aggregationMethod ?? null,
    input: addScorecardToInput(scorecard, calculator),
  };
};
