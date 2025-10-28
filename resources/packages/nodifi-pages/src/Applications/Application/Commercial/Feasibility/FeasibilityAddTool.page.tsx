import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { FeasibilityToolSelector, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const FeasibilityAddTool = () => {
  const { application } = useParams();
  const navigate = useNavigate();

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Feasibility"
          buttonProps={{
            onClick: () => navigate(paths.applications.application.commercial.feasibility.href(application)),
          }}
        />
        <PageTitle title="Add Tool" />
      </PageHeader>
      <PageContent>
        <FeasibilityToolSelector
          onSelected={(tool) =>
            navigate(
              paths.applications.application.commercial.feasibility.tools.toolType.create.href(
                application,
                tool.value as string
              )
            )
          }
        />
      </PageContent>
    </PageContainer>
  );
};

export default FeasibilityAddTool;
