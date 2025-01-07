import { Factory as BaseFactory, GroupDataFactory, UserSettingDataFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<{ user: App.Data.UserData; tenant: App.Data.TenantData }> {
  protected override definition() {
    return {
      user: {
        id: faker.helpers.unique(faker.string.uuid),
        name: faker.person.fullName(),
        firstName: faker.person.firstName(),
        lastName: faker.person.lastName(),
        username: faker.internet.userName(),
        email: faker.internet.email(),
        groups: GroupDataFactory.createMany(2),
        phone: faker.phone.number(),
        userSettings: UserSettingDataFactory.create(),
        defaultGroup: GroupDataFactory.create(),
        features: {
          applications: true,
          tickAndFlicks: true,
          quotes: true,
          scenarios: true,
          equifax: true,
          integrations: true,
          internalUserFeatures: true,
          applicationForms: true,
          commercialScenarios2025: true,
        },
      },
      tenant: {
        id: 'tenant',
        name: 'Nodifi Testing Tenant',
        subdomain: 'nodifi',
        nodifiCloudUrl: '',
        nodifiDataUrl: '',
        theme: {
          logo: 'lmgaf',
          primaryColour: '#327E73',
          secondaryColour: '#416A9F',
          tertiaryColour: '#EA9B7B',
          sidebarColour: '#E8E8E8',
          sidebarTextColour: '#000000',
        },
        features: {
          brokerBible: true,
          serviceabilityCalculator: false,
          fillApplication: false,
          loginWithMyCrm: true,
          enablementV2: true,
          commercialEnablement: false,
        },
      },
    };
  }

  public withDefaultGroup() {
    return this.afterCreate((obj) => {
      const defaultGroup = GroupDataFactory.create();

      return {
        ...obj,
        groups: [...obj.user.groups, defaultGroup],
        defaultGroup,
      };
    });
  }

  public testAdmin() {
    return this.afterCreate((obj) => ({
      ...obj,
      name: 'Testing Admin',
      username: 'testing.admin',
      email: 'testing.admin@nodifi.com.au',
    }));
  }

  public toolsAccess() {
    return this.afterCreate((obj) => ({
      ...obj,
      userSettings: UserSettingDataFactory.toolsAccess(),
      tenant: {
        ...obj.tenant,
        features: {
          ...obj.tenant.features,
          serviceabilityCalculator: true,
        },
      },
    }));
  }
}

export const UserDataFactory = new Factory();
