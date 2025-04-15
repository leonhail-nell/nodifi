import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import { partySchema, propertyDevelopmentFundingWorksheetFormSchema } from '../../schemas';
import { useCreatePropertyDevelopmentFundingWorksheetCalculator } from './useCreatePropertyDevelopmentFundingWorksheetCalculator';
import { useEditPropertyDevelopmentFundingWorksheetCalculator } from './useEditPropertyDevelopmentFundingWorksheetCalculator';
import { useGetPropertyDevelopmentFundingWorksheetCalculator } from './useGetPropertyDevelopmentFundingWorksheetCalculator';

export const propertyDevelopmentFundingWorksheetCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet),
  parties: z.array(partySchema),
  input: propertyDevelopmentFundingWorksheetFormSchema,
});

export type PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType = z.infer<
  typeof propertyDevelopmentFundingWorksheetCalculatorFormSchema
>;

export const usePropertyDevelopmentFundingWorksheetForm = () => {
  const { application, calculator } = useParams();
  const { data, isSuccess } = useGetPropertyDevelopmentFundingWorksheetCalculator(application, calculator);
  const { mutate: createPropertyDevelopmentFundingWorksheetMutation } =
    useCreatePropertyDevelopmentFundingWorksheetCalculator();
  const { mutate: editPropertyDevelopmentFundingWorksheetMutation } =
    useEditPropertyDevelopmentFundingWorksheetCalculator();
  const navigate = useNavigate();

  const methods = useForm<PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType>({
    resolver: zodResolver(propertyDevelopmentFundingWorksheetCalculatorFormSchema),
    defaultValues: {
      type: CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet,
      parties: [],
      input: {
        selectedBusiness: undefined,
        calculatorName: '',
        description: '',
        address: '',
        properties: [{ typeOfProperty: '', units: '', unitValue: '' }],
        developmentCosts: {
          acquisition: {
            landValuation: {
              totalCost: '',
              contributions: '',
            },
            acquisitionCosts: {
              totalCost: '',
              contributions: '',
            },
            approvalCosts: {
              totalCost: '',
              contributions: '',
            },
            otherCosts: {
              totalCost: '',
              contributions: '',
            },
          },
          development: {
            constructionCosts: {
              totalCost: '',
              contributions: '',
            },
            contingency: {
              totalCost: '',
              contributions: '',
            },
            councilFees: {
              totalCost: '',
              contributions: '',
            },
            statutoryCosts: {
              totalCost: '',
              contributions: '',
            },
            consultants: {
              totalCost: '',
              contributions: '',
            },
            strataCosts: {
              totalCost: '',
              contributions: '',
            },
            managementFees: {
              totalCost: '',
              contributions: '',
            },
            marketing: {
              totalCost: '',
              contributions: '',
            },
            sellingCosts: {
              totalCost: '',
              contributions: '',
            },
            financingCosts: {
              totalCost: '',
              contributions: '',
            },
            openSpaceFees: {
              totalCost: '',
              contributions: '',
            },
          },
          gst: {
            totalCost: '',
            contributions: '',
          },
          capitalisedInterest: {
            totalCost: '',
            contributions: '',
          },
        },
        sellingPercentage: '',
        totalPresales: '',
      },
    },
    ...(isSuccess && data
      ? {
          values: {
            type: CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet,
            parties: data?.parties || [],
            input: {
              ...data?.input,
              selectedBusiness: data?.parties.at(0) || undefined,
            },
          },
        }
      : {}),
    mode: 'onChange',
  });

  const { handleSubmit, setError } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        if (!data.input.selectedBusiness) {
          setError(
            'input.selectedBusiness',
            { type: 'custom', message: t('common.required', { ns: 'fields', field: 'A business' }) },
            { shouldFocus: true }
          );
          return;
        }

        return calculator
          ? editPropertyDevelopmentFundingWorksheetMutation(
              { application, calculator, data },
              { onSuccess: () => navigate('../../../') }
            )
          : createPropertyDevelopmentFundingWorksheetMutation(
              { application, data },
              { onSuccess: () => navigate('../../../') }
            );
      })(),
    [
      application,
      calculator,
      createPropertyDevelopmentFundingWorksheetMutation,
      editPropertyDevelopmentFundingWorksheetMutation,
      handleSubmit,
      navigate,
      setError,
    ]
  );

  return { methods, store };
};
