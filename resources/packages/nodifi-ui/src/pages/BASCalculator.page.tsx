import { useCallback, useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import {
  BASCalculatorForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '../components';
import { useBASCalculatorExport, useBusinessActivityStatementForm, useCurrentUser } from '../hooks';

export const BASCalculator = () => {
  const { methods, getValues } = useBusinessActivityStatementForm();
  const { isNodifiCRM } = useCurrentUser();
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
    <PageContainer size={'lg'}>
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
