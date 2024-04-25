import {
  propertyDevelopmentFundingWorksheetFormSchema,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components/PropertyDevelopmentFundingWorksheet/PropertyDevelopmentFundingWorksheet.schema';
import {
  mapWithIndexAndFilterInvalidRows,
  useCreatePropertyDevelopmentFundingWorksheetCalculator,
  useDownloadBlob,
  useEditPropertyDevelopmentFundingWorksheetCalculator,
  useGetPropertyDevelopmentFundingWorksheetCalculator,
  usePropertyDevelopmentFundingWorksheetExport,
} from '@/hooks';
import { partySchema } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';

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
            parties: data?.parties || [],
            input: {
              ...data?.input,
              selectedBusiness: data?.parties.at(0) || undefined,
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

  const [blobFile, setBlobFile] = useState('');

  const downloadBlob = useDownloadBlob(
    blobFile,
    `property-development-funding-worksheet-${format(new Date(), 'yyyyMMddss')}`
  );
  const calculatorExport = usePropertyDevelopmentFundingWorksheetExport();

  const handleExport = useCallback(() => {
    handleSubmit((values: { input: PropertyDevelopmentFundingWorksheetSchemaType }) => {
      values.input.properties.pop();
      calculatorExport.mutate(
        {
          ...values.input,
          properties: {
            ...mapWithIndexAndFilterInvalidRows(values?.input.properties),
          },
        },
        {
          onSuccess: (file) => {
            setBlobFile(file);
            downloadBlob();
          },
        }
      );
    })();
  }, [handleSubmit, downloadBlob, calculatorExport]);

  return { handleExport, methods, store };
};
