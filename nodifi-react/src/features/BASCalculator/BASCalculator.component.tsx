import { BASCalculatorForm, PageContainer, PageContent, PageHeader, PageTitle, PageTitleProps } from '@/components';
import { useBASCalculatorExport, useBusinessActivityStatementForm, useDownloadBlob } from '@/hooks';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider } from 'react-hook-form';

export const BASCalculator = () => {
  const [blobFile, setBlobFile] = useState('');

  const { methods, getValues } = useBusinessActivityStatementForm();

  const calculatorExport = useBASCalculatorExport();

  const downloadBlob = useDownloadBlob(blobFile, `business-activity-statement-${format(new Date(), 'yyyyMMddss')}`);

  const handleExport = useCallback(async () => {
    const file = await calculatorExport.mutateAsync({
      name: getValues('input.name'),
      description: getValues('input.description'),
      fiscalQuarters: getValues('input.fiscalQuarters'),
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
        disabled: !getValues('input.name'),
      },
    ];
  }, [handleExport, getValues]);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="BAS Profit Calculator" actions={pageTitleActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <BASCalculatorForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
