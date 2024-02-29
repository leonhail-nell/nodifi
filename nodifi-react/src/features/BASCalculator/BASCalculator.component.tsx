import {
  BASCalculatorForm,
  BASCalculatorFormSchema,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  type BASCalculatorFormSchemaType,
  type BASCalculatorQuarterSchemaType,
} from '@/components';
import { useBASCalculator, useBASCalculatorExport, useDownloadBlob } from '@/hooks';
import { BASCalculatorQuarterOption, BASCalculatorSelectedQuartersOption } from '@/types';
import { generateQuarters } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useFieldArray, useForm } from 'react-hook-form';

export const BASCalculator = () => {
  const defaultQuarters = useMemo(() => generateQuarters(new Date(), -4).reverse(), []);
  const selectedQuarter = useMemo(() => (defaultQuarters[0] ? defaultQuarters[0] : undefined), [defaultQuarters]);
  const defaultEndDate = useMemo(
    () => (selectedQuarter ? format(selectedQuarter.endDate, 'yyyy-MM-dd') : ''),
    [selectedQuarter]
  );
  const [addedQuarters, setAddedQuarters] = useState<BASCalculatorSelectedQuartersOption[]>([
    {
      selected: selectedQuarter,
      quarters: defaultQuarters,
    },
  ]);
  const [blobFile, setBlobFile] = useState('');

  const methods = useForm<BASCalculatorFormSchemaType>({
    resolver: zodResolver(BASCalculatorFormSchema),
    defaultValues: {
      name: '',
      description: '',
      fiscalQuarters: [
        {
          endDate: defaultEndDate,
          totalSalesExGst: '',
          gstOnSales: '',
          totalPurchasesExGst: '',
          gstOnPurchases: '',
          adjustments: '',
          salariesAndWages: '',
        },
      ],
    },
    mode: 'onChange',
  });
  const { control, getValues, watch, setValue } = methods;
  const { replace } = useFieldArray({
    name: 'fiscalQuarters',
    control,
  });

  const { data: basCalculatorData } = useBASCalculator({
    name: getValues('name'),
    description: getValues('description'),
    fiscalQuarters: getValues('fiscalQuarters'),
  });
  const calculatorExport = useBASCalculatorExport();

  const downloadBlob = useDownloadBlob(blobFile, `business-activity-statement-${format(new Date(), 'yyyyMMddss')}`);

  const handleAdd = useCallback(() => {
    setAddedQuarters((prevState) => {
      const selected = defaultQuarters[addedQuarters.length] ? defaultQuarters[addedQuarters.length] : undefined;
      const newData = [{ selected: selected, quarters: defaultQuarters }];
      return [...prevState, ...newData];
    });
  }, [setAddedQuarters, addedQuarters, defaultQuarters]);

  const handleUpdate = useCallback(
    (value?: BASCalculatorQuarterOption, selectedIndex?: number) => {
      const newQuarters = addedQuarters.map((quarters, index) => {
        if (index === selectedIndex && value) {
          return { ...quarters, selected: value };
        }
        return quarters;
      });
      setAddedQuarters(newQuarters);
    },
    [setAddedQuarters, addedQuarters]
  );

  useEffect(() => {
    const newFiscalQuarters: BASCalculatorQuarterSchemaType[] = addedQuarters.map((q) => {
      const selectedEndDate = q.selected?.endDate ? format(q.selected?.endDate, 'yyyy-MM-dd') : '';
      const existingQuarter = getValues('fiscalQuarters').find((quarter) => quarter.endDate === selectedEndDate);
      return {
        endDate: existingQuarter?.endDate ? existingQuarter.endDate : selectedEndDate,
        totalSalesExGst: existingQuarter?.totalSalesExGst ?? '',
        gstOnSales: existingQuarter?.gstOnSales ?? '',
        totalPurchasesExGst: existingQuarter?.totalPurchasesExGst ?? '',
        gstOnPurchases: existingQuarter?.gstOnPurchases ?? '',
        adjustments: existingQuarter?.adjustments ?? '',
        salariesAndWages: existingQuarter?.salariesAndWages ?? '',
      };
    });
    replace(newFiscalQuarters);
    setValue('fiscalQuarters', newFiscalQuarters);
  }, [addedQuarters, replace, setValue, getValues]);

  const handleExport = useCallback(async () => {
    const file = await calculatorExport.mutateAsync({
      name: getValues('name'),
      description: getValues('description'),
      fiscalQuarters: getValues('fiscalQuarters'),
    });

    setBlobFile(file);
    downloadBlob();
  }, [getValues, downloadBlob, calculatorExport]);

  const pageTitleActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        onClick: handleExport,
        variant: 'light',
        disabled: !getValues('name'),
      },
    ];
  }, [handleExport, getValues]);

  watch();

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="BAS Profit Calculator" actions={pageTitleActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <BASCalculatorForm
            results={basCalculatorData}
            quarters={addedQuarters}
            addQuarter={handleAdd}
            updateQuarter={handleUpdate}
            removeQuarter={(selectedIndex) =>
              setAddedQuarters(addedQuarters.filter((_, index) => selectedIndex !== index))
            }
          />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
