import {
  LoginFooter,
  LoginForm,
  PageContainer,
  PageContent,
  PageFooter,
  PageHeader,
  PageTitle,
} from '../../components';

export const LoginIndex = () => {
  return (
    <PageContainer size={'sm'}>
      <PageHeader>
        <PageTitle title={'Login'} />
      </PageHeader>
      <PageContent>
        <LoginForm onLogin={() => true} />
      </PageContent>
      <PageFooter alignItems={'center'} position={'fixed'} bottom={0} left={0} width={'100%'}>
        <LoginFooter />
      </PageFooter>
    </PageContainer>
  );
};
