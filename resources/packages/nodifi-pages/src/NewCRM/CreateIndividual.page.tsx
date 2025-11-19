import { CreateIndividualForm, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const CreateIndividual = () => {
  return (
    <PageContainer size={'md'}>
      <PageHeader>
        <PageTitle title={'Create Individual'} />
      </PageHeader>
      <PageContent>
        <CreateIndividualForm />
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Create Individual',
          onClick: () => true,
        }}
      />
    </PageContainer>
  );
};

export default CreateIndividual;
