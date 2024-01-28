import {
  BASCalculatorDrawer,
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
import { Modal } from '@/constants';
import { useBASCalculator, useBASCalculatorExport, useDownloadBlob, useModal } from '@/hooks';
import { BASCalculatorQuarterOption } from '@/types';
import { generateQuarters } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { EditOutlined } from '@mui/icons-material';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useFieldArray, useForm } from 'react-hook-form';

export const BASCalculator = () => {
  const defaultQuarters = useMemo(() => generateQuarters(new Date(), -4).reverse(), []);
  const [selectedQuarters, setSelectedQuarters] = useState<BASCalculatorQuarterOption[]>(defaultQuarters);
  const [blobFile, setBlobFile] = useState('');

  const [open] = useModal(Modal.BASCalculatorQuarters);

  const methods = useForm<BASCalculatorFormSchemaType>({
    resolver: zodResolver(BASCalculatorFormSchema),
    defaultValues: {
      name: '',
      description: '',
      fiscalQuarters: selectedQuarters.map((q) => {
        return {
          endDate: format(q.endDate, 'yyyy-MM-dd'),
          totalSales: '0',
          totalSalesIncludesGst: true,
          totalPurchases: '0',
          totalPurchasesIncludesGst: true,
          adjustments: '0',
          salariesAndWages: '0',
        };
      }),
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

  const downloadBlob = useDownloadBlob(blobFile, `bas-calculator-${format(new Date(), 'yyyyMMddss')}`, 'pdf');

  const handleSave = useCallback(
    (quarters: BASCalculatorQuarterOption[]) => {
      setSelectedQuarters(quarters);

      const newFiscalQuarters: BASCalculatorQuarterSchemaType[] = quarters.map((q) => {
        const existingQuarter = getValues('fiscalQuarters').find(
          (quarter) => quarter.endDate === format(q.endDate, 'yyyy-MM-dd')
        );

        return {
          endDate: format(q.endDate, 'yyyy-MM-dd'),
          totalSales: existingQuarter?.totalSales ?? '0',
          totalSalesIncludesGst: existingQuarter?.totalSalesIncludesGst ?? true,
          totalPurchases: existingQuarter?.totalPurchases ?? '0',
          totalPurchasesIncludesGst: existingQuarter?.totalPurchasesIncludesGst ?? true,
          adjustments: existingQuarter?.adjustments ?? '0',
          salariesAndWages: existingQuarter?.salariesAndWages ?? '0',
        };
      });

      replace(newFiscalQuarters);
      setValue('fiscalQuarters', newFiscalQuarters);
    },
    [setSelectedQuarters, getValues, replace, setValue]
  );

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
      {
        label: 'Quarters',
        onClick: open,
        icon: EditOutlined,
      },
    ];
  }, [handleExport, open, getValues]);

  watch();

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="BAS Calculator" actions={pageTitleActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <BASCalculatorForm results={basCalculatorData} quarters={selectedQuarters} />
        </FormProvider>
      </PageContent>
      <BASCalculatorDrawer onSave={handleSave} />
    </PageContainer>
  );
};
