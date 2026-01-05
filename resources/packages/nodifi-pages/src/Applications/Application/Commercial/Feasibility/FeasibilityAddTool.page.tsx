import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { FeasibilityToolSelector, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router';

const FeasibilityAddTool = () => {
  const { application } = useParams();
  const navigate = useNavigate();

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label="Feasibility"
              buttonProps={{
                onClick: () => navigate(paths.applications.application.commercial.feasibility.href(application)),
              }}
            />
          }
          title="Add Tool"
        />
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
