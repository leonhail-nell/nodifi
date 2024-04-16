import { propertyDevelopmentFundingWorksheetFormSchema } from '@/components/PropertyDevelopmentFundingWorksheet/PropertyDevelopmentFundingWorksheet.schema';
import {
  useCreatePropertyDevelopmentFundingWorksheetCalculator,
  useEditPropertyDevelopmentFundingWorksheetCalculator,
  useGetPropertyDevelopmentFundingWorksheetCalculator,
} from '@/hooks';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';

export const propertyDevelopmentFundingWorksheetCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet),
  people: z.array(
    z.object({
      id: z.string(),
      name: z.string(),
    })
  ),
  businesses: z.array(
    z.object({
      id: z.string(),
      registeredBusinessName: z.string(),
    })
  ),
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
      people: [],
      businesses: [],
      input: {
        businessId: '',
        calculatorName: '',
        description: '',
        address: '',
        properties: [{ typeOfProperty: '', units: '', unitValue: '' }],
        developmentCosts: {
          acquisition: {
            landValuation: {
              totalCost: '0',
              contributions: '0',
            },
            acquisitionCosts: {
              totalCost: '0',
              contributions: '0',
            },
            approvalCosts: {
              totalCost: '0',
              contributions: '0',
            },
            otherCosts: {
              totalCost: '0',
              contributions: '0',
            },
          },
          development: {
            constructionCosts: {
              totalCost: '0',
              contributions: '0',
            },
            contingency: {
              totalCost: '0',
              contributions: '0',
            },
            councilFees: {
              totalCost: '0',
              contributions: '0',
            },
            statutoryCosts: {
              totalCost: '0',
              contributions: '0',
            },
            consultants: {
              totalCost: '0',
              contributions: '0',
            },
            strataCosts: {
              totalCost: '0',
              contributions: '0',
            },
            managementFees: {
              totalCost: '0',
              contributions: '0',
            },
            marketing: {
              totalCost: '0',
              contributions: '0',
            },
            sellingCosts: {
              totalCost: '0',
              contributions: '0',
            },
            financingCosts: {
              totalCost: '0',
              contributions: '0',
            },
            openSpaceFees: {
              totalCost: '0',
              contributions: '0',
            },
          },
          gst: {
            totalCost: '0',
            contributions: '0',
          },
          capitalisedInterest: {
            totalCost: '0',
            contributions: '0',
          },
        },
        sellingPercentage: '0',
        totalPresales: '0',
      },
    },
    ...(isSuccess && data
      ? {
          values: {
            type: CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet,
            people: data?.people || [],
            businesses: data?.businesses || [],
            input: {
              ...data?.input,
              properties: [...data.input.properties, { typeOfProperty: '', units: '', unitValue: '' }],
            },
          },
        }
      : {}),
    mode: 'onChange',
  });

  const { handleSubmit } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        calculator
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
    ]
  );

  return { methods, store };
};
