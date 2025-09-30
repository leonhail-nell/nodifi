import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EquifaxBeneficialOwnershipForm,
  EquifaxReportError,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../../components';
import { useEquifaxGetBeneficialOwnership, useEquifaxRunBeneficialOwnership } from '../../../../hooks';
import { EquifaxBeneficialOwnershipFormSchema, EquifaxBeneficialOwnershipFormSchemaType } from '../../../../schemas';

export const EquifaxCompanyBeneficialOwnership = () => {
  const navigate = useNavigate();
  const params = useParams();
  const { mutate, isLoading, error, isError } = useEquifaxRunBeneficialOwnership();
  const { data: reportData } = useEquifaxGetBeneficialOwnership(params?.id);

  const methods = useForm<EquifaxBeneficialOwnershipFormSchemaType>({
    resolver: zodResolver(EquifaxBeneficialOwnershipFormSchema),
    defaultValues: {
      acn: undefined,
    },
    mode: 'onBlur',
    values: {
      acn: reportData?.formRequest?.acn ?? '',
    },
  });

  const { handleSubmit } = methods;

  const handleRunReport = useCallback(
    (values: EquifaxBeneficialOwnershipFormSchemaType) => {
      mutate(values, {
        onSuccess: (response) => {
          navigate(`/equifax/beneficial-owner/${response.id}`);
        },
      });
    },
    [navigate, mutate]
  );

  if (isLoading) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`../`) }} />
        <PageTitle title={`Company Beneficial Ownership`} />
      </PageHeader>

      {!isError && (
        <>
          <PageContent spacing={4}>
            <FormProvider {...methods}>
              <EquifaxBeneficialOwnershipForm />
            </FormProvider>
          </PageContent>
          <PageActions
            primaryAction={{
              text: 'Run Report',
              onClick: () => handleSubmit(handleRunReport, (errors) => console.error('Form errors: ', errors))(),
            }}
          />
        </>
      )}

      {isError && (
        <EquifaxReportError
          title={error.response.statusText}
          message={error.response.data?.message.toString() ?? ''}
          code={error.response.status}
        />
      )}
    </PageContainer>
  );
};
