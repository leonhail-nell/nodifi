import { CrmLoaderData } from '@/routes/loaders/crmLoader';
import { paths } from '@/routes/paths';
import {
  BASCalculatorForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  useBASCalculatorExport,
  useBusinessActivityStatementForm,
  useRouteLoaderData,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const BASCalculator = () => {
  const { methods, getValues } = useBusinessActivityStatementForm();
  const { isNodifiCRM } = useRouteLoaderData<CrmLoaderData>(paths.tools.path);
  const navigate = useNavigate();
  const { mutate: calculatorExport, isLoading } = useBASCalculatorExport();

  const name = useWatch({
    control: methods.control,
    name: 'input.name',
  });

  const handleExport = useCallback(
    () =>
      calculatorExport({
        name: getValues('input.name'),
        description: getValues('input.description'),
        fiscalQuarters: getValues('input.fiscalQuarters'),
      }),
    [getValues, calculatorExport]
  );

  const pageTitleActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        onClick: handleExport,
        variant: 'light',
        disabled: name === '',
        loading: isLoading,
      },
    ];
  }, [name, handleExport, isLoading]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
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

export default BASCalculator;
