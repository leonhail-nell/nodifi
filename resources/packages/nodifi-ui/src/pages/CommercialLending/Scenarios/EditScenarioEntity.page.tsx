import Add from '@mui/icons-material/Add';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  DeleteDialog,
  EditScenarioEntity as EditScenarioEntityBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleProps,
} from '../../../components';
import { useDeleteScenarioEntity, useScenarioEntity } from '../../../hooks';
import { useNotifications } from '../../../providers';

export const EditScenarioEntity = () => {
  const { application, scenario, entity } = useParams();
  const [open, setOpen] = useState(false);
  const notification = useNotifications();
  const navigate = useNavigate();
  const { data: scenarioEntity, isSuccess } = useScenarioEntity(application, scenario, entity, {
    useErrorBoundary: true,
  });
  const deleteScenarioEntity = useDeleteScenarioEntity();

  const handleDeleteScenarioEntity = useCallback(() => {
    deleteScenarioEntity.mutate(
      { application, scenario, entity },
      {
        onSuccess: () => navigate('../'),
        onError: () => {
          notification.addNotification({
            title: 'Failed to delete scenario entity',
            severity: 'error',
          });
          setOpen(false);
        },
      }
    );
  }, [application, deleteScenarioEntity, entity, navigate, notification, scenario]);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Facility',
        onClick: () => {
          navigate('./facilities');
        },
        icon: Add,
        variant: 'light',
      },
    ];
  }, [navigate]);

  if (!isSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Back'} onClick={() => navigate('../')} />

        <PageTitle
          title={'Business Lending Facilities'}
          subtitle={scenarioEntity.business.name ?? ''}
          actions={pageActions}
        />
      </PageHeader>

      <PageContent>
        <EditScenarioEntityBlock entity={scenarioEntity} />
      </PageContent>

      <PageActions
        tertiaryAction={{
          text: 'Delete',
          icon: DeleteOutlined,
          buttonProps: {
            variant: 'text',
            color: 'error',
          },
          onClick: () => setOpen(true),
        }}
      />

      <DeleteDialog
        onDelete={() => handleDeleteScenarioEntity()}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Business Lending Facilities?'}
        description={`Are you sure you want to delete the business lending facilities from this scenario?`}
      />
    </PageContainer>
  );
};
export default EditScenarioEntity;
