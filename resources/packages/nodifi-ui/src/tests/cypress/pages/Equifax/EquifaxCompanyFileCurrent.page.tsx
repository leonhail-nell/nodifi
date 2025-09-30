import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EquifaxCompanyFileCurrentForm,
  EquifaxReportError,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../../components';
import { useEquifaxGetBeneficialOwnership, useEquifaxRunCompanyFileCurrent } from '../../../../hooks';
import { EquifaxCompanyFileCurrentFormSchema, EquifaxCompanyFileCurrentFormSchemaType } from '../../../../schemas';

export const EquifaxCompanyFileCurrentPage = () => {
  const navigate = useNavigate();
  const params = useParams();
  const { mutate, isLoading, error, isError } = useEquifaxRunCompanyFileCurrent();
  const { data: reportData } = useEquifaxGetBeneficialOwnership(params?.id);

  const methods = useForm<EquifaxCompanyFileCurrentFormSchemaType>({
    resolver: zodResolver(EquifaxCompanyFileCurrentFormSchema),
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
    (values: EquifaxCompanyFileCurrentFormSchemaType) => {
      mutate(values, {
        onSuccess: (response) => {
          navigate(`/equifax/company-file-current/${response.id}`);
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
        <PageTitle title={`Company File Current`} />
      </PageHeader>

      {isError ? (
        <EquifaxReportError
          title={error.response.statusText}
          message={error.response.data?.message.toString() ?? ''}
          code={error.response.status}
        />
      ) : (
        <>
          <PageContent spacing={4}>
            <FormProvider {...methods}>
              <EquifaxCompanyFileCurrentForm />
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
    </PageContainer>
  );
};
