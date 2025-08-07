import {
  GlassGuide as GlassGuideComponent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCurrentUser,
} from '@nodifi/ui';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

const GlassGuide = (): ReactElement => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useCurrentUser();

  return (
    <PageContainer size="md" disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Tools" buttonProps={{ onClick: () => navigate('/tools') }} hide={isNodifiCRM} />
        <PageTitle title="Glass's Guide" />
      </PageHeader>

      <PageContent>
        <GlassGuideComponent />
      </PageContent>
    </PageContainer>
  );
};

export default GlassGuide;
