import { zodResolver } from '@hookform/resolvers/zod';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxCompanyFileCurrentForm,
  EquifaxCompanyFileCurrentFormSchema,
  EquifaxCompanyFileCurrentFormSchemaType,
  EquifaxReportError,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useEquifaxGetBeneficialOwnership,
  useEquifaxRunCompanyFileCurrent,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const EquifaxCompanyFileCurrent = () => {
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
          navigate(paths.tools.equifax.companyFileCurrent.report.href(response.id));
        },
      });
    },
    [navigate, mutate]
  );

  if (isLoading) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" to={paths.tools.equifax.href()} />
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

export default EquifaxCompanyFileCurrent;
