import { DataRequestIframe, NavigationBack, PageContainer, PageContent, PageHeader, PageTitleMeta } from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const DataRequestPage = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <PageTitleMeta>
          <title>{`Data Request Form`}</title>
        </PageTitleMeta>
        <NavigationBack label={'Back'} buttonProps={{ onClick: () => navigate(-1) }} />
      </PageHeader>
      <PageContent alignItems={'center'}>
        <DataRequestIframe />
      </PageContent>
    </PageContainer>
  );
};

export default DataRequestPage;
