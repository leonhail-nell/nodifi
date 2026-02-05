import { zodResolver } from '@hookform/resolvers/zod';
import { groups as paths } from '@nodifi/paths/shared/groups.paths';
import {
  CreateGroupForm,
  createGroupSchema,
  CreateGroupSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCreateGroup,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const CreateGroup = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: createGroup, isPending: isCreatingGroup } = useCreateGroup();

  const methods = useForm<CreateGroupSchemaType>({
    resolver: zodResolver(createGroupSchema),
    defaultValues: {
      name: '',
      groupSummary: undefined,
    },
    mode: 'onBlur',
  });

  const {
    handleSubmit,
    formState: { isValid },
  } = methods;

  const handleCreateGroup = useCallback(() => {
    handleSubmit((data) => {
      createGroup(data, {
        onSuccess: (data) => {
          addNotification({
            title: 'Group created successfully.',
            severity: 'success',
          });
          navigate(paths.groups.group.overview.href(data.id));
        },

        onError: () =>
          addNotification({
            title: 'Failed to create group.',
            severity: 'error',
          }),
      });
    })();
  }, [createGroup, navigate, addNotification, handleSubmit]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Create Group'} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <CreateGroupForm />
        </FormProvider>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Create Group',
          onClick: handleCreateGroup,
          buttonProps: { loading: isCreatingGroup, disabled: !isValid },
        }}
      />
    </PageContainer>
  );
};

export default CreateGroup;
