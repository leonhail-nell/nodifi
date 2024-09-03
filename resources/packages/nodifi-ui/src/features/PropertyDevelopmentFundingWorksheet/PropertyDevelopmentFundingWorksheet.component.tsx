import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PropertyDevelopmentFundingWorksheetForm,
} from '@/components';
import { NodifiIntegrations } from '@/constants';
import {
  useEmbed,
  usePropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetFormExport,
} from '@/hooks';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const PropertyDevelopmentFundingWorksheet = () => {
  const { methods } = usePropertyDevelopmentFundingWorksheetForm();
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  const {
    formState: { errors },
    getValues,
    handleSubmit,
  } = methods;

  const { handleExport, isLoading } = usePropertyDevelopmentFundingWorksheetFormExport(getValues, handleSubmit);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        disabled: Object.keys(errors).length > 0 || getValues('input.calculatorName') === '',
        onClick: handleExport,
        loading: isLoading,
      },
    ];
  }, [errors, getValues, handleExport, isLoading]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
        <PageTitle title={'Property Development Funding Worksheet'} actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <PropertyDevelopmentFundingWorksheetForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
