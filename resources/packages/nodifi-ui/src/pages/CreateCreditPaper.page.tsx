import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { NodifiEnumValuesApplicationType } from '@nodifi/types';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import {
  ApplicationOwner,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../components';
import { Owner } from '../constants';
import { useApplicationOwnerAccess, useCreateCreditPaperApplication } from '../hooks';
import { CreateCreditPaperSchemaType, createCreditPaperSchema } from '../schemas';

export const CreateCreditPaper = () => {
  const applicationOwnerAccess = useApplicationOwnerAccess();
  const createCreditPaper = useCreateCreditPaperApplication();

  const methods = useForm<CreateCreditPaperSchemaType>({
    resolver: zodResolver(createCreditPaperSchema),
    defaultValues: {
      applicationOwner: {
        owner: undefined,
        groupId: undefined,
        ownerId: undefined,
      },
    },
    ...(applicationOwnerAccess.isFetched
      ? {
          values: {
            applicationOwner: {
              owner: applicationOwnerAccess.canSelectSelf ? Owner.Me : Owner.OtherUser,
              groupId: applicationOwnerAccess.defaultUserGroupId,
              ownerId: applicationOwnerAccess.defaultUserId,
            },
          },
        }
      : null),
    mode: 'onChange',
  });

  const { handleSubmit, setValue } = methods;

  const handleSuccess = useCallback((data: App.Data.Applications.ApplicationData) => {
    window.location.href = `/v2/applications/${data.guid}`;
  }, []);

  const onCreate = useCallback(
    (data: CreateCreditPaperSchemaType) => {
      createCreditPaper.mutate(
        {
          owner_user_id: data.applicationOwner.ownerId,
          group_id: data.applicationOwner.groupId,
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
    handleSubmit(onCreate, (errors) => console.error('Form errors: ', errors))();
  }, [handleSubmit, onCreate]);

  const shouldSkip = useMemo(() => {
    return applicationOwnerAccess.isFetched && !applicationOwnerAccess.showGroups && !applicationOwnerAccess.showUser;
  }, [applicationOwnerAccess]);

  useEffect(() => {
    if (shouldSkip && createCreditPaper.isIdle) {
      onCreate({
        applicationOwner: {
          owner: Owner.Me,
          groupId: applicationOwnerAccess.defaultUserGroupId,
          ownerId: applicationOwnerAccess.defaultUserId,
        },
      });
    }

    if (applicationOwnerAccess.isFetched && !applicationOwnerAccess.showGroups) {
      setValue('applicationOwner.groupId', applicationOwnerAccess.defaultUserGroupId);
    }

    if (applicationOwnerAccess.isFetched && !applicationOwnerAccess.showUser) {
      setValue('applicationOwner.ownerId', applicationOwnerAccess.defaultUserId);
      setValue('applicationOwner.owner', Owner.Me);
    }
  }, [shouldSkip, onCreate, setValue, applicationOwnerAccess, createCreditPaper.isIdle]);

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
export default CreateCreditPaper;
