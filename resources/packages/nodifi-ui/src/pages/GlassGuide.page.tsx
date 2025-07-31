import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  GlassGuide as GlassGuideComponent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../components';
import { useCurrentUser } from '../hooks';

export const GlassGuide = (): ReactElement => {
  const navigate = useNavigate();
  const { isNodifiCRM } = useCurrentUser();

  return (
    <PageContainer size="md">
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
