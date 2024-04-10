import {
  ApplicationOwner,
  ApplicationOwnerSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  applicationOwnerSchema,
} from '@/components';
import { useApplicationOwnerAccess, useCreateApplication } from '@/hooks';
import { NodifiEnumValuesApplicationType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const CreateCreditPaper = () => {
  const methods = useForm<ApplicationOwnerSchemaType>({
    resolver: zodResolver(applicationOwnerSchema),
    defaultValues: {
      owner: undefined,
      groupId: undefined,
      ownerId: undefined,
    },
    mode: 'onChange',
  });

  const { handleSubmit } = methods;

  const applicationOwnerAccess = useApplicationOwnerAccess();
  const createCreditPaper = useCreateApplication();
  const navigate = useNavigate();

  const handleSuccess = useCallback(
    (data: App.Data.Applications.ApplicationData) => {
      navigate(`/v2/applications/${data.guid}/enquiry`, { replace: true });
    },
    [navigate]
  );

  const onCreate = useCallback(
    (data: ApplicationOwnerSchemaType) => {
      createCreditPaper.mutate(
        {
          owner_user_id: data.ownerId,
          group_id: data.groupId,
          template: NodifiEnumValuesApplicationType.CommercialLending,
        },
        {
          onSuccess: handleSuccess,
        }
      );
    },
    [createCreditPaper, handleSuccess]
  );

  const handleCreate = useCallback(() => {
    handleSubmit(onCreate)();
  }, [handleSubmit, onCreate]);

  const shouldSkip = useMemo(() => {
    return applicationOwnerAccess.isFetched && !applicationOwnerAccess.showGroups && !applicationOwnerAccess.showUser;
  }, [applicationOwnerAccess]);

  useEffect(() => {
    if (shouldSkip && !createCreditPaper.isLoading) {
      onCreate({
        owner: 'Me',
        groupId: applicationOwnerAccess?.groups?.[0]?.id ?? '',
        ownerId: applicationOwnerAccess?.users?.[0]?.id ?? '',
      });
    }
  }, [shouldSkip, onCreate, applicationOwnerAccess, createCreditPaper.isLoading]);

  return shouldSkip ? (
    <PageLoader isLoading />
  ) : (
    <PageContainer size="md">
      <Stack height="100%">
        <Stack flex={1}>
          <PageHeader>
            <PageTitle title="New Credit Paper" />
          </PageHeader>
          <PageContent>
            <FormProvider {...methods}>
              <ApplicationOwner access={applicationOwnerAccess} />
            </FormProvider>
          </PageContent>
          <PageActions
            primaryAction={{
              text: 'Create Application',
              onClick: handleCreate,
              buttonProps: {
                loading: createCreditPaper.isLoading,
              },
            }}
          />
        </Stack>
      </Stack>
    </PageContainer>
  );
};
