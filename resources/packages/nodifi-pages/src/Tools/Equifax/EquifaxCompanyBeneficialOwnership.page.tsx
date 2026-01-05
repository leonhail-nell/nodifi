import { zodResolver } from '@hookform/resolvers/zod';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxBeneficialOwnershipForm,
  EquifaxBeneficialOwnershipFormSchema,
  EquifaxBeneficialOwnershipFormSchemaType,
  EquifaxReportError,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useEquifaxGetBeneficialOwnership,
  useEquifaxRunBeneficialOwnership,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const EquifaxCompanyBeneficialOwnership = () => {
  const navigate = useNavigate();
  const params = useParams();
  const { mutate, isPending, error, isError } = useEquifaxRunBeneficialOwnership();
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
          navigate(paths.tools.equifax.beneficialOwner.report.href(response.id));
        },
      });
    },
    [navigate, mutate]
  );

  if (isPending) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Equifax Reports" to={paths.tools.equifax.href()} />}
          title={`Company Beneficial Ownership`}
        />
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

export default EquifaxCompanyBeneficialOwnership;
