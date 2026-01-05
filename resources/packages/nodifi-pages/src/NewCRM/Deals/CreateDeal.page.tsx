import {
  CreateDealForm,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@nodifi/ui';

const CreateDeal = () => {
  return (
    <PageContainer size={'md'}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack title={'Deals'} to={'../'} />} title={'Create Deal'} />
      </PageHeader>
      <PageContent>
        <CreateDealForm />
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Create Application',
          onClick: () => true,
        }}
      />
    </PageContainer>
  );
};

export default CreateDeal;
