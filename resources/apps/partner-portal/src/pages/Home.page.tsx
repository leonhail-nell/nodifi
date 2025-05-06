import { ContactCard } from '@nodifi/ui';

const Home = () => {
  return (
    <>
      <ContactCard
        name={'bob'}
        role={'developer'}
        email={'bob@nodifi.com'}
        phone={'123456789'}
        image={'https://i.pravatar.cc/300'}
      />
    </>
  );
};

export default Home;
