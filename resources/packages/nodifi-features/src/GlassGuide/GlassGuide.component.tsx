import {
  GlassGuide as GlassGuideComponent,
  NavigationBack,
  NodifiIntegrations,
  PageContainer,
  PageHeader,
  PageTitle,
  useEmbed,
} from '@nodifi/ui';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

export const GlassGuide = (): ReactElement => {
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  return (
    <PageContainer size="md">
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
        <PageTitle title="Glass's Guide" />
      </PageHeader>

      <GlassGuideComponent />
    </PageContainer>
  );
};
