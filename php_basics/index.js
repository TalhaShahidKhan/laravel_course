let name = "talha";
console.log("Hi " + name);
console.log(`Hi ${name}`);

const skills = ["JavaScript", "React", "Node"];
const projects = { title: "Todo App", stars: 10 };

skills.forEach((skill) => console.log(skill));

function greet(name) {
  console.log("hello " + name);
}

class User {
  constructor(name) {
    this.name = name;
  }
}

const user = new User("Talha");
console.log(user.name);

if (projects.stars >= 50) {
  console.log("famous Project");
} else if (projects.stars >= 10) {
  console.log("Popular Project");
} else {
  console.log("new Project");
}

class Project {
  static create(title) {
    return "Created" + title;
  }
}
console.log(Project.create("Portfolio"));

function handle(path, callback) {
  console.log(path + " --> " + callback());
}

handle("/", () => "Home Page");
