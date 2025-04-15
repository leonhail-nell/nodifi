import { useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PropertyDevelopmentFundingWorksheetForm,
} from '../components';
import { NodifiIntegrations } from '../constants';
import {
  useEmbed,
  usePropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetFormExport,
} from '../hooks';

export const PropertyDevelopmentFundingWorksheet = () => {
  const { methods } = usePropertyDevelopmentFundingWorksheetForm();
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  const {
    formState: { errors },
    handleSubmit,
  } = methods;

  const name = useWatch({
    control: methods.control,
    name: 'input.calculatorName',
  });

  const { handleExport, isLoading } = usePropertyDevelopmentFundingWorksheetFormExport(handleSubmit);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        disabled: Object.keys(errors).length > 0 || name === '',
        onClick: handleExport,
        loading: isLoading,
      },
    ];
  }, [errors, handleExport, isLoading, name]);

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
