import Add from '@mui/icons-material/Add';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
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
  useDeleteScenarioEntity,
  useNotifications,
  useScenarioEntity,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const EditScenarioEntity = () => {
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
        onSuccess: () =>
          navigate(paths.applications.application.commercial.scenarios.scenario.href(application, scenario)),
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
          navigate(
            paths.applications.application.commercial.scenarios.scenario.entity.facilities.href(
              application,
              scenario,
              entity
            )
          );
        },
        icon: Add,
        variant: 'light',
      },
    ];
  }, [navigate, application, scenario, entity]);

  if (!isSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label={'Back'}
          to={paths.applications.application.commercial.scenarios.scenario.href(application, scenario)}
        />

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
