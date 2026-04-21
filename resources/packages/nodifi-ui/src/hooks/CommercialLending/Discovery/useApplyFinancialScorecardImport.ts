import { clientApi } from '@nodifi/client-api';
import { TypeOfCalculatorsFinancialScorecardsEnumsDataType } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { FinancialDocumentImportFormSchemaType } from '../../../schemas';

type MappedValue = {
  year: string;
  months: string;
  type: TypeOfCalculatorsFinancialScorecardsEnumsDataType;
  scorecardCategory: FinancialDocumentImportFormSchemaType['years'][0]['categories'][0]['values'][0]['scorecardCategory'];
  value: number;
};

const transformValue = (
  year: string,
  months: string,
  type: TypeOfCalculatorsFinancialScorecardsEnumsDataType,
  value: FinancialDocumentImportFormSchemaType['years'][0]['categories'][0]['values'][0]
): MappedValue => ({
  year,
  months,
  type,
  scorecardCategory: value.scorecardCategory,
  value: value.value,
});

const transformCategory = (
  year: string,
  months: string,
  type: TypeOfCalculatorsFinancialScorecardsEnumsDataType,
  category: FinancialDocumentImportFormSchemaType['years'][0]['categories'][0]
): MappedValue[] => [
  ...category.values.filter((o) => !!o.scorecardCategory).map((o) => transformValue(year, months, type, o)),
  ...(category.categories?.reduce<MappedValue[]>(
    (acc, curr) => [...acc, ...transformCategory(year, months, type, curr)],
    []
  ) ?? []),
];

const transformRequest = (formData: FinancialDocumentImportFormSchemaType) => ({
  mapping: formData.years.reduce<MappedValue[]>(
    (acc, year) => [
      ...acc,
      ...(year.categories?.reduce<MappedValue[]>(
        (acc, category) => [
          ...acc,
          ...transformCategory(year.mappedYear, year.mappedNumberOfMonths, year.mappedDataType, category),
        ],
        []
      ) ?? []),
    ],
    []
  ),
});

export const useApplyFinancialScorecardImport = (
  application?: string,
  calculator?: string,
  data?: FinancialDocumentImportFormSchemaType
) => {
  return useQuery({
    queryKey: [
      'applications',
      application,
      'forms',
      'discovery',
      'financial-scorecard',
      calculator,
      'apply-financial-scorecard-import',
      data,
    ],
    queryFn: () =>
      clientApi.post<App.Calculators.FinancialScorecards.Data.Scorecard>(
        `applications/${application}/forms/discovery/financial-scorecard/${calculator}/apply-financial-scorecard-import`,
        data && transformRequest(data)
      ),
    enabled: !!application && !!calculator && !!data,
    placeholderData: keepPreviousData,
  });
};
