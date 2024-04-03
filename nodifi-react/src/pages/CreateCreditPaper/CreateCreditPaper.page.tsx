import {
  ApplicationOwner,
  ApplicationOwnerSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  applicationOwnerSchema,
} from '@/components';
import { useAccessibleGroups, useAccessibleUsers, useCreateApplication, useCurrentUser } from '@/hooks';
import { NodifiEnumValuesApplicationType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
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

  const { handleSubmit, watch } = methods;
  const groupId = watch('groupId');

  const { data: currentUser } = useCurrentUser();
  const { data: groups, isFetching: groupsFetching } = useAccessibleGroups();
  const { data: users, isFetching: usersFetching } = useAccessibleUsers('', groupId);
  const createCreditPaper = useCreateApplication();
  const navigate = useNavigate();

  const handleSucess = useCallback(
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
          onSuccess: handleSucess,
        }
      );
    },
    [createCreditPaper, handleSucess]
  );

  const handleCreate = useCallback(() => {
    handleSubmit(onCreate)();
  }, [handleSubmit, onCreate]);

  return (
    <PageContainer size="md">
      <Stack height="100%">
        <Stack flex={1}>
          <PageHeader>
            <PageTitle title="New Credit Paper" />
          </PageHeader>
          <PageContent>
            <FormProvider {...methods}>
              <ApplicationOwner
                users={users ?? []}
                usersFetching={usersFetching}
                groups={groups ?? []}
                groupsFetching={groupsFetching}
                currentUser={currentUser?.user}
                onSkip={handleCreate}
              />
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
