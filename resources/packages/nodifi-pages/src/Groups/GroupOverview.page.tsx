import {
  GroupOverviewContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetGroup,
  useValidatedParams,
} from '@nodifi/ui';

const GroupOverview = () => {
  const { group } = useValidatedParams('group');
  const { data } = useGetGroup(group);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Overview'} />
      </PageHeader>
      <PageContent>
        <GroupOverviewContent data={data} />
      </PageContent>
    </PageContainer>
  );
};

export default GroupOverview;
