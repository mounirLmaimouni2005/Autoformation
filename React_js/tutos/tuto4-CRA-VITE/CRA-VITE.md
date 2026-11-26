---
marp: true
theme: default
paginate: true
---

# Creating a React Project

## Create React App (CRA) and Vite

---

## 1. What Do CRA and Vite Do?

React helps us build user interfaces with components. To start a React project, we also need tools to create the project, run a development server, and prepare the app for production.

- **Create React App (CRA)** is an older tool that creates and runs React projects.
- **Vite** is a modern build tool that can create and run React projects.

Both let us write React components and JSX. They are alternatives for setting up a project; we do not need to use both in the same project.

---

## 2. Create a Project with CRA

Make sure Node.js and npm are installed, then run:

```bash
npx create-react-app my-cra-app
cd my-cra-app
npm start
```

CRA starts the development server and opens the app in a browser. Its usual local address is `http://localhost:3000`.

To create a production build, run:

```bash
npm run build
```

---

## 3. Create a Project with Vite

Run:

```bash
npm create vite@latest my-vite-app -- --template react
cd my-vite-app
npm install
npm run dev
```

Open the local address printed in the terminal (often `http://localhost:5173`).

To create a production build, run:

```bash
npm run build
```

---

## 4. Use the React App

After creating either project, open its `src` folder and edit the main component:

- CRA: `src/App.js`
- Vite: `src/App.jsx`

For example, replace the component with:

```jsx
function App() {
  return (
    <main>
      <h1>Hello, React!</h1>
      <p>My first React project is running.</p>
    </main>
  );
}

export default App;
```

Save the file. The development server updates the page so you can see your changes.

---

## 5. Which One Should We Choose?

| | CRA | Vite |
|---|---|---|
| Status | Older; no longer recommended for new projects | Modern and commonly used |
| Start command | `npm start` | `npm run dev` |
| Production build | `npm run build` | `npm run build` |

For a new project, choose Vite unless your course or an existing project specifically requires CRA. CRA is still useful to recognize when working with older React projects.

---

## Conclusion

CRA and Vite both help us create and run React projects. CRA is an older option; Vite is a good starting point for a new project. In either one, we write React components, run the development server, and build the app for production.